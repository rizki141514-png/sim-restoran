<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\Table;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $pelayan = User::where('role', 'pelayan')->first();
        $kasir   = User::where('role', 'kasir')->first();
        $tables  = Table::all();
        $menus   = Menu::all();

        if (!$pelayan || !$kasir || $tables->isEmpty() || $menus->isEmpty()) {
            $this->command->warn('Seeder Order dilewati karena data master belum lengkap.');
            return;
        }

        $paymentMethods = ['cash', 'transfer', 'qris'];

        for ($i = 1; $i <= 30; $i++) {
            // Generate random date within the last 30 days
            $orderDate = Carbon::now()->subDays(rand(0, 30))->subMinutes(rand(10, 300));
            
            // Random table
            $table = $tables->random();

            // Order Code
            $dateStr = $orderDate->format('Ymd');
            $sequence = str_pad($i, 4, '0', STR_PAD_LEFT);
            $orderCode = "ORD-{$dateStr}-{$sequence}";

            // Select 2-5 random items
            $itemCount = rand(2, 5);
            $selectedMenus = $menus->random($itemCount);
            
            $totalPrice = 0;
            $orderItems = [];

            foreach ($selectedMenus as $menu) {
                $qty = rand(1, 3);
                $subtotal = $menu->price * $qty;
                $totalPrice += $subtotal;

                $orderItems[] = [
                    'menu_id'       => $menu->id,
                    'menu_name'     => $menu->name,
                    'price'         => $menu->price,
                    'quantity'      => $qty,
                    'subtotal'      => $subtotal,
                    'special_notes' => rand(0, 1) ? 'Catatan dummy' : null,
                ];
            }

            DB::transaction(function () use ($orderCode, $table, $pelayan, $kasir, $totalPrice, $orderItems, $orderDate, $paymentMethods) {
                // Buat Order
                $order = Order::create([
                    'order_code'    => $orderCode,
                    'table_id'      => $table->id,
                    'user_id'       => $pelayan->id,
                    'customer_name' => 'Customer ' . rand(1, 100),
                    'status'        => 'paid',
                    'total_price'   => $totalPrice,
                    'notes'         => null,
                    'order_time'    => $orderDate,
                ]);

                // Buat Items
                foreach ($orderItems as $item) {
                    $order->items()->create($item);
                }

                // Kalkulasi Pajak dan Payment
                $subtotal = $totalPrice;
                $tax      = round($subtotal * 0.10, 2);
                $total    = $subtotal + $tax;
                $method   = $paymentMethods[array_rand($paymentMethods)];

                $paidAmount = $method === 'cash' ? ceil($total / 10000) * 10000 : $total;
                $changeAmount = max(0, $paidAmount - $total);

                // Buat Payment
                $order->payment()->create([
                    'user_id'        => $kasir->id,
                    'payment_method' => $method,
                    'total_amount'   => $total,
                    'paid_amount'    => $paidAmount,
                    'change_amount'  => $changeAmount,
                    'paid_at'        => $orderDate->copy()->addMinutes(rand(30, 90)),
                ]);
            });
        }
    }
}
