<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LowStockNotification extends Notification
{
    use Queueable;

    protected $low_stock_product_names;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $low_stock_product_names)
    {
        $this->low_stock_product_names = $low_stock_product_names;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Low Stock Alert - Products Need Restocking')
            ->greeting('Hello Admin,')
            ->line('The following products are running low in stock:')
            ->line($this->low_stock_product_names)
            ->line('Please restock these products as soon as possible to avoid stockouts.')
            ->line('Thank you for your attention.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [

        ];
    }
}
