<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Daftar order yang siap dibayar.
     */
    public function index(Request $request)
    {
        $query = Order::with(['table', 'user', 'items']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default: order yang belum dibayar (pending, cooking, served)
            $query->whereIn('status', ['pending', 'cooking', 'served']);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest('order_time')->paginate(15)->withQueryString();

        return view('kasir.index', compact('orders'));
    }

    /**
     * Form pembayaran untuk order tertentu.
     */
    public function show(Order $order)
    {
        if ($order->status === 'paid') {
            return redirect()->route('kasir.index')
                ->with('error', 'Pesanan ini sudah dibayar.');
        }
        if ($order->status === 'cancelled') {
            return redirect()->route('kasir.index')
                ->with('error', 'Pesanan ini sudah dibatalkan.');
        }

        $order->load(['table', 'user', 'items']);

        $subtotal = $order->total_price;
        $tax      = round($subtotal * 0.10, 2);
        $total    = $subtotal + $tax;

        return view('kasir.pay', compact('order', 'subtotal', 'tax', 'total'));
    }

    /**
     * Proses pembayaran.
     */
    public function store(Request $request, Order $order)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,transfer,qris',
            'paid_amount'    => 'required|numeric|min:0',
        ]);

        $subtotal = (float) $order->total_price;
        $tax      = round($subtotal * 0.10, 2);
        $total    = $subtotal + $tax;

        if ($request->payment_method === 'cash' && $request->paid_amount < $total) {
            return back()->withInput()
                ->with('error', 'Nominal bayar kurang! Minimal Rp ' . number_format($total, 0, ',', '.'));
        }

        // Untuk transfer/qris → paid_amount = total
        $paidAmount   = $request->payment_method === 'cash' ? (float) $request->paid_amount : $total;
        $changeAmount = max(0, $paidAmount - $total);

        try {
            $payment = DB::transaction(function () use ($order, $request, $total, $paidAmount, $changeAmount) {
                // Buat payment record
                $payment = Payment::create([
                    'order_id'       => $order->id,
                    'user_id'        => auth()->id(),
                    'payment_method' => $request->payment_method,
                    'total_amount'   => $total,
                    'paid_amount'    => $paidAmount,
                    'change_amount'  => $changeAmount,
                    'paid_at'        => now(),
                ]);

                // Update order status → paid
                $order->update(['status' => 'paid']);

                // Update meja → available
                $order->table()->update(['status' => 'available']);

                return $payment;
            });

            return redirect()->route('kasir.receipt', $order)
                ->with('success', 'Pembayaran berhasil diproses!');

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Halaman struk pembayaran.
     */
    public function receipt(Order $order)
    {
        $order->load(['table', 'user', 'items', 'payment']);

        if (!$order->payment) {
            return redirect()->route('kasir.index')
                ->with('error', 'Pesanan ini belum dibayar.');
        }

        return view('kasir.receipt', compact('order'));
    }
}
