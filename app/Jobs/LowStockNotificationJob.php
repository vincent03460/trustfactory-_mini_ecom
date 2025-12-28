<?php

namespace App\Jobs;

use App\Notifications\LowStockNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class LowStockNotificationJob implements ShouldQueue
{
    use Queueable;

    protected $low_stock_product_name_array;

    /**
     * Create a new job instance.
     */
    public function __construct(array $low_stock_product_name_array)
    {
        $this->low_stock_product_name_array = $low_stock_product_name_array;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (empty($this->low_stock_product_name_array)) {
            Log::warning('LowStockNotificationJob: Empty product array received');

            return;
        }

        $productNames = implode(', ', $this->low_stock_product_name_array);

        // Send notification directly to admin email address
        $adminEmail = config('shop_setting.admin_email');

        if (! $adminEmail) {
            Log::warning('LowStockNotificationJob: Admin email not configured', [
                'products' => $this->low_stock_product_name_array,
            ]);

            return;
        }

        try {
            Notification::route('mail', $adminEmail)
                ->notify(new LowStockNotification($productNames));

            Log::info('Low stock notification sent successfully', [
                'admin_email' => $adminEmail,
                'products' => $this->low_stock_product_name_array,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send low stock notification', [
                'admin_email' => $adminEmail,
                'products' => $this->low_stock_product_name_array,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }
}
