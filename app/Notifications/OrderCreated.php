<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderCreated extends Notification
{
    use Queueable;

    public function __construct(
        public Order $order
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(__('Order Confirmation'))
            ->greeting(__('Hello').' '.$notifiable->name.'!')
            ->line(__('Your order :number has been confirmed.', [
                'number' => $this->order->order_number,
            ]))
            ->line(__('Total amount: :amount', [
                'amount' => number_format($this->order->total_amount, 2),
            ]))
            ->action(__('View Order'), route('orders.show', $this->order->id));
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'message' => __('Order :number confirmed. Total: :amount', [
                'number' => $this->order->order_number,
                'amount' => number_format($this->order->total_amount, 2),
            ]),
        ];
    }
}
