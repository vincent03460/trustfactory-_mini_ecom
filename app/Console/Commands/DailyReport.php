<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class DailyReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:daily-report';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Daily Evening Report for ordered products';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Fetch today's sold products
        $today = Carbon::today()->toDateString();

        $soldProducts = DB::table('orders as o')
            ->join('order_details as od', 'o.id', '=', 'od.order_id')
            ->join('products as p', 'od.product_id', '=', 'p.id')
            ->whereDate('o.created_at', $today)
            ->select('p.name', DB::raw('SUM(od.quantity) as total_sold'))
            ->groupBy('p.name')
            ->get();

        // Calculate total quantity
        $totalQuantity = $soldProducts->sum('total_sold');

        if ($totalQuantity > 0) {
            // Get admin email from config (same as LowStockNotificationJob)
            $adminEmail = config('shop_setting.admin_email');
            if (! $adminEmail) {
                $this->error('Admin email not configured. Please set ADMIN_EMAIL in your .env file.');

                return 1;
            }

            // Send the report
            Mail::send('emails.daily_report', [
                'today' => $today,
                'soldProducts' => $soldProducts,
                'totalQuantity' => $totalQuantity,
            ], function ($message) use ($adminEmail, $today) {
                $message->to($adminEmail)
                    ->subject("Daily Product Sales Report - $today");
            });

            $this->info("Daily report sent to admin ($adminEmail).");
        }
    }
}
