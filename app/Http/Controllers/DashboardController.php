<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Table;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today     = Carbon::today();
        $yesterday = Carbon::yesterday();

        // === Total pendapatan hari ini ===
        $revenueToday = Payment::whereDate('paid_at', $today)->sum('total_amount');
        $revenueYesterday = Payment::whereDate('paid_at', $yesterday)->sum('total_amount');
        $revenueChange = $revenueYesterday > 0
            ? round((($revenueToday - $revenueYesterday) / $revenueYesterday) * 100, 1)
            : ($revenueToday > 0 ? 100 : 0);

        // === Jumlah order aktif (pending & cooking) ===
        $activeOrders = Order::whereIn('status', ['pending', 'cooking'])->count();

        // === Meja terisi vs kosong ===
        $tables = Table::all();
        $tablesAvailable = $tables->where('status', 'available')->count();
        $tablesOccupied  = $tables->where('status', 'occupied')->count();
        $tablesReserved  = $tables->where('status', 'reserved')->count();
        $tablesTotal     = $tables->count();

        // === Menu terlaris hari ini (top 5) ===
        $topMenus = OrderItem::select('menu_name', DB::raw('SUM(quantity) as total_qty'))
            ->whereDate('created_at', $today)
            ->groupBy('menu_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // === Pendapatan 7 hari terakhir (untuk chart) ===
        $chartLabels = [];
        $chartData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $chartData[]   = (float) Payment::whereDate('paid_at', $date)->sum('total_amount');
        }

        // === Pesanan aktif terbaru (untuk tabel) ===
        $recentOrders = Order::with(['table', 'user'])
            ->whereIn('status', ['pending', 'cooking', 'served'])
            ->orderByDesc('order_time')
            ->limit(10)
            ->get();

        // === Semua meja untuk grid status ===
        $allTables = Table::orderBy('table_number')->get();

        return view('dashboard', compact(
            'revenueToday', 'revenueYesterday', 'revenueChange',
            'activeOrders',
            'tablesAvailable', 'tablesOccupied', 'tablesReserved', 'tablesTotal',
            'topMenus',
            'chartLabels', 'chartData',
            'recentOrders', 'allTables'
        ));
    }
}
