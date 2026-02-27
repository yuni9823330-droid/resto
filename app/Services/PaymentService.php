<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    /**
     * Inisialisasi record Payment (status = unpaid) saat Order berpindah ke AwaitingPayment.
     * Dipanggil otomatis oleh OrderService::transitionTo setelah delivered → awaiting_payment.
     */
    public function initiate(Order $order): Payment
    {
        // Idempotent: kalau sudah ada, kembalikan yang lama
        if ($order->payment) {
            return $order->payment;
        }

        return Payment::create([
            'order_id' => $order->id,
            'status' => Payment::STATUS_UNPAID,
            'amount_paid' => 0,
            'change_amount' => 0,
        ]);
    }

    /**
     * Kasir memproses pembayaran:
     * 1. Validasi Order masih AwaitingPayment
     * 2. Hitung kembalian
     * 3. Simpan & tandai Paid
     * 4. Trigger Order → Completed
     *
     * @param  array  $data  ['method' => string, 'amount_paid' => numeric]
     *
     * @throws \RuntimeException|\App\Exceptions\InvalidStateTransitionException
     */
    public function process(Payment $payment, array $data, User $kasir): void
    {
        $order = $payment->order;

        if (! $order->isAwaitingPayment()) {
            throw new \RuntimeException(
                "Pembayaran hanya bisa diproses saat pesanan berstatus 'Menunggu Pembayaran'. Status saat ini: [{$order->status}]."
            );
        }

        $amountPaid = (float) $data['amount_paid'];
        $changeAmount = $amountPaid - (float) $order->total_amount;

        if ($changeAmount < 0) {
            throw new \RuntimeException(
                'Jumlah pembayaran kurang dari total tagihan.'
            );
        }

        DB::transaction(function () use ($payment, $data, $kasir, $amountPaid, $changeAmount, $order) {
            // Update payment → Processing
            $payment->update([
                'method' => $data['method'],
                'amount_paid' => $amountPaid,
                'change_amount' => $changeAmount,
                'status' => Payment::STATUS_PROCESSING,
                'processed_by' => $kasir->id,
            ]);

            // Tandai Paid
            $this->markPaid($payment);

            // Trigger Order → Completed (stok dikurangi di dalam OrderService)
            app(OrderService::class)->transitionTo($order, Order::STATUS_COMPLETED);
        });
    }

    /**
     * Tandai payment sebagai Paid.
     */
    public function markPaid(Payment $payment): void
    {
        $payment->update(['status' => Payment::STATUS_PAID]);
    }

    /**
     * Tandai payment sebagai Failed (uang tidak cukup / ditolak kasir).
     */
    public function markFailed(Payment $payment): void
    {
        $payment->update(['status' => Payment::STATUS_FAILED]);
    }
}
