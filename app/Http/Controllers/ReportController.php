<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Halaman laporan transaksi.
     */
    public function index(Request $request)
    {
        // Tentukan periode
        $period = $request->input('period', 'daily');
        [$startDate, $endDate] = $this->resolveDates($request, $period);

        // Query dasar: payments yang sudah lunas
        $baseQuery = Payment::whereBetween('paid_at', [$startDate->startOfDay(), $endDate->endOfDay()]);

        if ($request->filled('payment_method')) {
            $baseQuery->where('payment_method', $request->payment_method);
        }
        if ($request->filled('cashier')) {
            $baseQuery->where('user_id', $request->cashier);
        }

        // === RINGKASAN ===
        $totalRevenue   = (clone $baseQuery)->sum('total_amount');
        $totalTx        = (clone $baseQuery)->count();
        $avgTransaction = $totalTx > 0 ? $totalRevenue / $totalTx : 0;

        // Menu terlaris
        $topMenuQuery = OrderItem::select('menu_name', DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->where('status', 'paid')
                  ->whereBetween('order_time', [$startDate->startOfDay(), $endDate->endOfDay()]);
            })
            ->groupBy('menu_name')
            ->orderByDesc('total_qty')
            ->first();

        // === CHART DATA ===
        // Pendapatan harian (line chart)
        $days = $startDate->copy()->diffInDays($endDate) + 1;
        $chartLabels = [];
        $chartRevenue = [];
        for ($i = 0; $i < $days && $i < 31; $i++) {
            $date = $startDate->copy()->addDays($i);
            $chartLabels[] = $date->format('d M');
            $chartRevenue[] = (float) Payment::whereDate('paid_at', $date)
                ->when($request->filled('payment_method'), fn($q) => $q->where('payment_method', $request->payment_method))
                ->when($request->filled('cashier'), fn($q) => $q->where('user_id', $request->cashier))
                ->sum('total_amount');
        }

        // Distribusi metode pembayaran (donut)
        $methodDist = Payment::select('payment_method', DB::raw('COUNT(*) as count'))
            ->whereBetween('paid_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->when($request->filled('cashier'), fn($q) => $q->where('user_id', $request->cashier))
            ->groupBy('payment_method')
            ->pluck('count', 'payment_method');

        // Top 5 menu (bar chart)
        $topMenus = OrderItem::select('menu_name', DB::raw('SUM(quantity) as total_qty'))
            ->whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->where('status', 'paid')
                  ->whereBetween('order_time', [$startDate->startOfDay(), $endDate->endOfDay()]);
            })
            ->groupBy('menu_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // === TABEL DETAIL ===
        $transactions = Payment::with(['order.table', 'order.items', 'user'])
            ->whereBetween('paid_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->when($request->filled('payment_method'), fn($q) => $q->where('payment_method', $request->payment_method))
            ->when($request->filled('cashier'), fn($q) => $q->where('user_id', $request->cashier))
            ->latest('paid_at')
            ->paginate(20)
            ->withQueryString();

        // Kasir list for filter
        $cashiers = User::whereIn('role', ['admin', 'kasir'])->orderBy('name')->get();

        return view('reports.index', compact(
            'period', 'startDate', 'endDate',
            'totalRevenue', 'totalTx', 'avgTransaction', 'topMenuQuery',
            'chartLabels', 'chartRevenue', 'methodDist', 'topMenus',
            'transactions', 'cashiers'
        ));
    }

    /**
     * Export PDF.
     */
    public function exportPdf(Request $request)
    {
        $period = $request->input('period', 'daily');
        [$startDate, $endDate] = $this->resolveDates($request, $period);

        $payments = Payment::with(['order.table', 'order.items', 'user'])
            ->whereBetween('paid_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->when($request->filled('payment_method'), fn($q) => $q->where('payment_method', $request->payment_method))
            ->when($request->filled('cashier'), fn($q) => $q->where('user_id', $request->cashier))
            ->latest('paid_at')
            ->get();

        $totalRevenue = $payments->sum('total_amount');
        $totalTx      = $payments->count();

        $pdf = Pdf::loadView('reports.pdf', compact(
            'payments', 'totalRevenue', 'totalTx', 'startDate', 'endDate'
        ))->setPaper('a4', 'landscape');

        return $pdf->download("laporan-transaksi-{$startDate->format('Ymd')}-{$endDate->format('Ymd')}.pdf");
    }

    /**
     * Export CSV.
     */
    public function exportCsv(Request $request)
    {
        $period = $request->input('period', 'daily');
        [$startDate, $endDate] = $this->resolveDates($request, $period);

        $payments = Payment::with(['order.table', 'order.items', 'user'])
            ->whereBetween('paid_at', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->when($request->filled('payment_method'), fn($q) => $q->where('payment_method', $request->payment_method))
            ->when($request->filled('cashier'), fn($q) => $q->where('user_id', $request->cashier))
            ->latest('paid_at')
            ->get();

        $filename = "laporan-transaksi-{$startDate->format('Ymd')}-{$endDate->format('Ymd')}.csv";

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($payments) {
            $file = fopen('php://output', 'w');
            // BOM untuk Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['Tanggal', 'No Order', 'Meja', 'Pelanggan', 'Kasir', 'Items', 'Total', 'Metode', 'Dibayar', 'Kembalian']);

            foreach ($payments as $p) {
                $items = $p->order->items->map(fn($i) => "{$i->menu_name} x{$i->quantity}")->implode(', ');
                fputcsv($file, [
                    $p->paid_at->format('d/m/Y H:i'),
                    $p->order->order_code,
                    $p->order->table->table_number ?? '-',
                    $p->order->customer_name ?: 'Walk-in',
                    $p->user->name ?? '-',
                    $items,
                    $p->total_amount,
                    strtoupper($p->payment_method),
                    $p->paid_amount,
                    $p->change_amount,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Resolve tanggal berdasarkan periode.
     */
    private function resolveDates(Request $request, string $period): array
    {
        return match ($period) {
            'weekly'  => [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()],
            'monthly' => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
            'custom'  => [
                Carbon::parse($request->input('start_date', now()->subDays(7))),
                Carbon::parse($request->input('end_date', now())),
            ],
            default   => [Carbon::today(), Carbon::today()], // daily
        };
    }
}
