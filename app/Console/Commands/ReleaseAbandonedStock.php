<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReleaseAbandonedStock extends Command
{
    protected $signature = 'orders:release-abandoned-stock';

    protected $description = 'Cancel PayMongo orders whose payment was never confirmed and give their reserved stock back';

    public function handle(): int
    {
        $cutoff = now()->subMinutes(60);

        $orders = DB::table('orders')
            ->where('payment_method', 'PayMongo')
            ->where('payment_status', 'pending')
            ->where('order_status', '!=', 'cancelled')
            ->where('created_at', '<', $cutoff)
            ->get();

        foreach ($orders as $order) {
            DB::transaction(function () use ($order) {
                DB::table('orders')->where('id', $order->id)->update([
                    'payment_status' => 'failed',
                    'order_status'   => 'cancelled',
                    'updated_at'     => now(),
                ]);

                foreach (DB::table('order_items')->where('order_id', $order->id)->get() as $item) {
                    DB::table('products')->where('id', $item->product_id)->increment('stock_quantity', $item->quantity);
                }
            });

            Log::info("Released stock for abandoned order {$order->order_number} (no PayMongo payment after 60 minutes).");
        }

        $this->info(count($orders) . ' abandoned order(s) released.');

        return self::SUCCESS;
    }
}
