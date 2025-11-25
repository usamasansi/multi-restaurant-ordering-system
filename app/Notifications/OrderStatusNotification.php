<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected $order;
    public function __construct($order)
    {
        $this->order = $order;
    }


    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Order Status Updated')
            ->greeting("Hello {$notifiable->name},")
            ->line("Your order #{$this->order->id} status has been updated.")
            ->line("New status: **{$this->order->status}**")
            ->action('View Order', url("/customer/orders/{$this->order->id}"))
            ->line('Thank you for using our app!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray($notifiable)
    {
        return [
            //

            'title' => 'Order Status Updated',
            'message' => 'Order #' . $this->order->id . ' is now ' . ucfirst($this->order->status),
            'order_id' => $this->order->id,
            'status' => $this->order->status,
        ];
    }
}
