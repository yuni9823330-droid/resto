<?php

namespace App\Services;

use App\Exceptions\InvalidStateTransitionException;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderService
{
    /**
     * Buat pesanan baru oleh pelayan, lalu otomatis transisi ke Processing.
     *
     * @param  array  $items  [['menu_id' => x, 'quantity' => y], ...]
     */
    public function createOrder(User $pelayan, array $items): Order
    {
        return DB::transaction(function () use ($pelayan, $items) {
            $order = Order::create([
                'status' => Order::STATUS_CREATED,
                'total_amount' => 0,
                'created_by' => $pelayan->id,
            ]);

            $total = 0;

            foreach ($items as $item) {
                $menu = Menu::findOrFail($item['menu_id']);

                if (! $menu->isActive()) {
                    throw new \RuntimeException("Menu \"{$menu->name}\" tidak tersedia untuk dipesan.");
                }

                if ($menu->stock < $item['quantity']) {
                    throw new \RuntimeException("Stok menu \"{$menu->name}\" tidak cukup. Tersisa: {$menu->stock}.");
                }

                $subtotal = $menu->price * $item['quantity'];
                $total += $subtotal;

                OrderDetail::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                ]);
            }

            $order->update(['total_amount' => $total]);

            $order->transitionTo(Order::STATUS_PROCESSING);

            return $order->fresh();
        });
    }

    /**
     * Transisi status order melalui FSM, dilakukan oleh $actor tertetu.
     * Role-gate divalidasi di controller/policy; service hanya enforce FSM.
     *
     * @throws InvalidStateTransitionException
     */
    public function transitionTo(Order $order, string $newStatus): void
    {
        DB::transaction(function () use ($order, $newStatus) {
            $order->transitionTo($newStatus);

            // Setelah Delivered → sistem otomatis pindah ke AwaitingPayment
            if ($newStatus === Order::STATUS_DELIVERED) {
                $order->transitionTo(Order::STATUS_AWAITING_PAYMENT);
                // Buat record Payment jika belum ada (idempotent)
                Payment::firstOrCreate(
                    ['order_id' => $order->id],
                    ['status' => Payment::STATUS_UNPAID],
                );
            }

            // Setelah Completed → kurangi stok menu
            if ($newStatus === Order::STATUS_COMPLETED) {
                $this->deductStock($order);
            }
        });
    }

    /**
     * Batalkan pesanan dengan validasi state dan kepemilikan.
     *
     * @throws InvalidStateTransitionException|\Illuminate\Auth\Access\AuthorizationException
     */
    public function cancelOrder(Order $order, User $actor): void
    {
        // Pelayan hanya bisa cancel pesanannya sendiri
        if ($actor->isPelayan() && $order->created_by !== $actor->id) {
            throw new \Illuminate\Auth\Access\AuthorizationException(
                'Pelayan hanya dapat membatalkan pesanan miliknya sendiri.'
            );
        }

        $order->transitionTo(Order::STATUS_CANCELLED);
    }

    /**
     * Kurangi stok setiap menu dalam order, update status jika habis.
     */
    private function deductStock(Order $order): void
    {
        foreach ($order->details()->with('menu')->get() as $detail) {
            $detail->menu->decrementStock($detail->quantity);
        }
    }
}
