<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;

class CancelUnpaidOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:cancel-unpaid';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel orders that are unpaid and older than 10 minutes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredOrders = \App\Models\Order::where('status', 0)
        ->where('created_at', '<=', Carbon::now()->subMinutes(10))
        ->get();
        foreach ($expiredOrders as $key => $order) {
            $order->update([
                'status' => 4,
            ]);
        }

  $this->info("count {$expiredOrders->count()} order deleted ✅");
    }
}
