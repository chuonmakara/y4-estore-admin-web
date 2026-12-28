<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OrderTestSeeder extends Seeder
{
    // Change this if your users.role column uses another value for customers.
    private const CUSTOMER_ROLE = 'customer';

    public function run(): void
    {
        if (DB::table('orders')->where('order_number', 'like', 'TEST-%')->exists()) {
            $this->command->warn('Test orders already exist. Nothing added.');
            return;
        }

        DB::transaction(function () {
            $now = now();
            $stamps = ['created_at' => $now, 'updated_at' => $now];
            $adminId = DB::table('users')->where('role', 'admin')->value('id');

            $customers = [];
            foreach (['Sok Dara', 'Chan Sreyneang', 'Kim Vuthy', 'Ly Sophea', 'Meas Rithy'] as $i => $name) {
                $email = 'test.customer'.($i + 1).'@example.com';
                $customers[] = DB::table('users')->where('email', $email)->value('id')
                    ?? DB::table('users')->insertGetId([
                        'name' => $name,
                        'email' => $email,
                        'password' => Hash::make(Str::random(20)),
                        'role' => self::CUSTOMER_ROLE,
                        'phone' => '01200000'.($i + 1),
                    ] + $stamps);
            }

            $products = [];
            foreach ([['Wireless Mouse', 'TEST-MOUSE', 12.50], ['Mechanical Keyboard', 'TEST-KEYB', 45.00],
                      ['USB-C Charger', 'TEST-CHRG', 18.00], ['Headphones', 'TEST-HEAD', 32.00]] as [$name, $sku, $price]) {
                $id = DB::table('products')->where('sku', $sku)->value('id')
                    ?? DB::table('products')->insertGetId(['name' => $name, 'sku' => $sku, 'price' => $price, 'stock' => 50] + $stamps);
                $products[] = ['id' => $id, 'price' => $price];
            }

            // [order_status, payment_method, payment_status]
            $cases = [
                ['pending', 'cod', 'unpaid'],
                ['pending', 'bank_transfer', 'pending_verification'],
                ['pending', 'bank_transfer', 'paid'],
                ['pending', 'bank_transfer', 'unpaid'],
                ['confirmed', 'cod', 'unpaid'],
                ['confirmed', 'bank_transfer', 'paid'],
                ['preparing', 'bank_transfer', 'paid'],
                ['shipping', 'cod', 'unpaid'],
                ['shipping', 'bank_transfer', 'paid'],
                ['delivered', 'cod', 'unpaid'],
                ['delivered', 'cod', 'paid'],
                ['delivered', 'bank_transfer', 'paid'],
                ['cancelled', 'cod', 'unpaid'],
            ];
            $flow = ['pending', 'confirmed', 'preparing', 'shipping', 'delivered'];

            foreach ($cases as $i => [$status, $method, $paymentStatus]) {
                $date = $now->copy()->subHours(count($cases) - $i);
                $first = $products[$i % 4];
                $second = $products[($i + 1) % 4];
                $total = $first['price'] * 2 + $second['price'];

                $orderId = DB::table('orders')->insertGetId([
                    'order_number' => 'TEST-'.str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                    'user_id' => $customers[$i % 5],
                    'order_date' => $date,
                    'total_amount' => $total,
                    'payment_status' => $paymentStatus,
                    'order_status' => $status,
                    'stock_deducted' => ! in_array($status, ['pending', 'cancelled']),
                ] + $stamps);

                foreach ([[$first, 2], [$second, 1]] as [$product, $qty]) {
                    DB::table('order_items')->insert(['order_id' => $orderId, 'product_id' => $product['id'],
                        'quantity' => $qty, 'unit_price' => $product['price']] + $stamps);
                }

                $bankSent = $method === 'bank_transfer' && $paymentStatus !== 'unpaid';
                $cashIn = $method === 'cod' && $paymentStatus === 'paid';
                DB::table('payments')->insert([
                    'order_id' => $orderId,
                    'payment_method' => $method,
                    'transaction_reference' => $bankSent ? 'TRX-TEST-'.($i + 1) : null,
                    'verification_status' => $bankSent ? ($paymentStatus === 'paid' ? 'verified' : 'pending') : null,
                    'collected_amount' => $cashIn ? $total : null,
                    'collected_at' => $cashIn ? $date : null,
                    'collected_by' => $cashIn ? $adminId : null,
                ] + $stamps);

                $step = array_search($status, $flow);
                $path = $status === 'cancelled' ? ['pending', 'cancelled'] : array_slice($flow, 0, $step + 1);
                foreach ($path as $n => $new) {
                    DB::table('order_status_histories')->insert(['order_id' => $orderId,
                        'old_status' => $n ? $path[$n - 1] : null, 'new_status' => $new, 'admin_id' => $adminId] + $stamps);
                }

                if ($step !== false && $step >= 1) {
                    DB::table('order_confirmations')->insert(['order_id' => $orderId, 'admin_id' => $adminId,
                        'confirmation_status' => 'confirmed', 'confirmation_date' => $date] + $stamps);
                }
                if ($step !== false && $step >= 3) {
                    DB::table('shipments')->insert([
                        'order_id' => $orderId,
                        'tracking_number' => 'TRK-TEST-'.($i + 1),
                        'shipping_provider' => 'J&T Express',
                        'shipping_status' => $status === 'delivered' ? 'delivered' : 'shipped',
                        'shipped_date' => $date,
                        'delivery_date' => $status === 'delivered' ? $date : null,
                    ] + $stamps);
                }
                if ($status === 'cancelled') {
                    DB::table('order_cancellations')->insert(['order_id' => $orderId, 'approved_by' => $adminId,
                        'cancellation_reason' => 'Customer changed their mind',
                        'cancellation_date' => $date, 'cancellation_status' => 'approved'] + $stamps);
                }
            }
        });
    }
}