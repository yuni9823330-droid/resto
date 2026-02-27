<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        if ($user->isPelayan()) {
            return $this->pelayanDashboard($user);
        }

        if ($user->isKoki()) {
            return $this->kokiDashboard();
        }

        if ($user->isKasir()) {
            return $this->kasirDashboard();
        }

        return view('dashboard');
    }

    private function adminDashboard()
    {
        $today = now()->toDateString();

        // KPI hari ini
        $totalPenjualanHariIni = Order::where('status', Order::STATUS_COMPLETED)
            ->whereDate('order_date', $today)
            ->sum('total_amount');

        $totalTransaksiHariIni = Order::where('status', Order::STATUS_COMPLETED)
            ->whereDate('order_date', $today)
            ->count();

        // Distribusi status order (semua waktu, exclude cancelled)
        $distribusiStatus = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        // Top 5 menu terlaris (dari completed orders)
        $topMenus = DB::table('order_details')
            ->join('menus', 'order_details.menu_id', '=', 'menus.id')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->where('orders.status', Order::STATUS_COMPLETED)
            ->select('menus.name', DB::raw('SUM(order_details.quantity) as total_terjual'))
            ->groupBy('menus.id', 'menus.name')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // Menu stok minimum
        $lowStockMenus = Menu::where('stock', '<=', 5)
            ->where('status', '!=', Menu::STATUS_INACTIVE)
            ->orderBy('stock')
            ->get();

        // Order aktif (bukan completed/cancelled)
        $activeOrdersCount = Order::whereNotIn('status', [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED])
            ->count();

        return view('admin.dashboard', compact(
            'totalPenjualanHariIni',
            'totalTransaksiHariIni',
            'distribusiStatus',
            'topMenus',
            'lowStockMenus',
            'activeOrdersCount',
        ));
    }

    private function pelayanDashboard($user)
    {
        $today = now()->toDateString();

        $pesananHariIni = Order::where('created_by', $user->id)
            ->whereDate('order_date', $today)
            ->count();

        $pesananAktif = Order::where('created_by', $user->id)
            ->whereNotIn('status', [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED])
            ->with('details')
            ->latest()
            ->limit(5)
            ->get();

        $pesananSelesaiHariIni = Order::where('created_by', $user->id)
            ->where('status', Order::STATUS_COMPLETED)
            ->whereDate('order_date', $today)
            ->count();

        return view('pelayan.dashboard', compact('pesananHariIni', 'pesananAktif', 'pesananSelesaiHariIni'));
    }

    private function kokiDashboard()
    {
        $antrianMasak = Order::whereIn('status', [Order::STATUS_CREATED, Order::STATUS_PROCESSING])
            ->with(['details.menu', 'creator'])
            ->oldest()
            ->limit(10)
            ->get();

        $totalAntrianHariIni = Order::whereIn('status', [Order::STATUS_CREATED, Order::STATUS_PROCESSING])
            ->whereDate('order_date', now()->toDateString())
            ->count();

        $selesaiHariIni = Order::whereIn('status', [Order::STATUS_READY, Order::STATUS_DELIVERED, Order::STATUS_AWAITING_PAYMENT, Order::STATUS_COMPLETED])
            ->whereDate('order_date', now()->toDateString())
            ->count();

        return view('koki.dashboard', compact('antrianMasak', 'totalAntrianHariIni', 'selesaiHariIni'));
    }

    private function kasirDashboard()
    {
        $today = now()->toDateString();

        $menungguPembayaran = Payment::with(['order.creator'])
            ->where('status', Payment::STATUS_UNPAID)
            ->latest()
            ->get();

        $totalPenjualanHariIni = Order::where('status', Order::STATUS_COMPLETED)
            ->whereDate('order_date', $today)
            ->sum('total_amount');

        $transaksiHariIni = Order::where('status', Order::STATUS_COMPLETED)
            ->whereDate('order_date', $today)
            ->count();

        return view('kasir.dashboard', compact('menungguPembayaran', 'totalPenjualanHariIni', 'transaksiHariIni'));
    }
}
