<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification
{
    use Queueable;

    public function __construct(
        public Order $order,
        public string $oldStatus,
        public string $newStatus
    ) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusText = $this->getStatusText($this->newStatus);

        return (new MailMessage)
            ->subject(__('Order Status Update'))
            ->greeting(__('Hello').' '.$notifiable->name.'!')
            ->line(__('Your order :number has been updated.', [
                'number' => $this->order->order_number,
            ]))
            ->line(__('New status: :status', ['status' => $statusText]))
            ->action(__('View Order'), route('orders.show', $this->order->id));
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
            'message' => __('Order :number status changed to :status', [
                'number' => $this->order->order_number,
                'status' => $this->getStatusText($this->newStatus),
            ]),
        ];
    }

    private function getStatusText(string $status): string
    {
        return match ($status) {
            'pending' => __('Pending'),
            'processing' => __('Processing'),
            'shipped' => __('Shipped'),
            'delivered' => __('Delivered'),
            'cancelled' => __('Cancelled'),
            'refunded' => __('Refunded'),
            default => $status,
        };
    }
}
