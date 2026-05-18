<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Daftar semua pesanan.
     */
    public function index(Request $request)
    {
        $query = Order::with(['table', 'user', 'items']);

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest('order_time')->paginate(15)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    /**
     * Form pemesanan baru — dua panel.
     */
    public function create()
    {
        $categories   = Category::where('is_active', true)->orderBy('name')->get();
        $menus        = Menu::where('is_available', true)->with('category')->orderBy('name')->get();
        $tables       = Table::where('status', 'available')->orderBy('table_number')->get();

        return view('orders.create', compact('categories', 'menus', 'tables'));
    }

    /**
     * Simpan order baru dengan DB::transaction.
     */
    public function store(Request $request)
    {
        $request->validate([
            'table_id'                 => 'required|exists:tables,id',
            'customer_name'            => 'nullable|string|max:100',
            'items'                    => 'required|array|min:1',
            'items.*.menu_id'          => 'required|exists:menus,id',
            'items.*.quantity'         => 'required|integer|min:1',
            'items.*.special_notes'    => 'nullable|string|max:255',
        ], [
            'table_id.required' => 'Pilih nomor meja terlebih dahulu.',
            'items.required'    => 'Tambahkan minimal 1 item menu.',
            'items.min'         => 'Tambahkan minimal 1 item menu.',
        ]);

        try {
            $order = DB::transaction(function () use ($request) {
                // Generate order code: ORD-YYYYMMDD-XXXX
                $today     = Carbon::today()->format('Ymd');
                $lastOrder = Order::where('order_code', 'like', "ORD-{$today}-%")
                    ->orderByDesc('order_code')
                    ->first();
                $sequence  = $lastOrder
                    ? intval(substr($lastOrder->order_code, -4)) + 1
                    : 1;
                $orderCode = "ORD-{$today}-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);

                // Hitung total
                $totalPrice = 0;
                $orderItems = [];

                foreach ($request->items as $item) {
                    $menu      = Menu::findOrFail($item['menu_id']);
                    $qty       = $item['quantity'];
                    $subtotal  = $menu->price * $qty;
                    $totalPrice += $subtotal;

                    $orderItems[] = [
                        'menu_id'       => $menu->id,
                        'menu_name'     => $menu->name,
                        'price'         => $menu->price,
                        'quantity'      => $qty,
                        'subtotal'      => $subtotal,
                        'special_notes' => $item['special_notes'] ?? null,
                    ];
                }

                // Buat order
                $order = Order::create([
                    'order_code'    => $orderCode,
                    'table_id'      => $request->table_id,
                    'user_id'       => auth()->id(),
                    'customer_name' => $request->customer_name,
                    'status'        => 'pending',
                    'total_price'   => $totalPrice,
                    'notes'         => $request->notes,
                    'order_time'    => now(),
                ]);

                // Buat order items
                foreach ($orderItems as $oi) {
                    $order->items()->create($oi);
                }

                // Update status meja → occupied
                Table::where('id', $request->table_id)->update(['status' => 'occupied']);

                return $order;
            });

            return redirect()->route('orders.show', $order)
                ->with('success', "Pesanan {$order->order_code} berhasil dibuat!");

        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Gagal membuat pesanan: ' . $e->getMessage());
        }
    }

    /**
     * Detail pesanan.
     */
    public function show(Order $order)
    {
        $order->load(['table', 'user', 'items', 'payment']);
        return view('orders.show', compact('order'));
    }

    /**
     * Update status pesanan (AJAX-friendly).
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,cooking,served,paid,cancelled',
        ]);

        $newStatus = $request->status;

        DB::transaction(function () use ($order, $newStatus) {
            $order->update(['status' => $newStatus]);

            // Jika paid/cancelled → meja kembali available
            if (in_array($newStatus, ['paid', 'cancelled'])) {
                $order->table()->update(['status' => 'available']);
            }
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status'  => $order->status,
                'message' => "Status pesanan diubah ke {$newStatus}.",
            ]);
        }

        return back()->with('success', "Status pesanan diubah ke {$newStatus}.");
    }
}
