<?php

namespace App\Modules\Gift\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Modules\Gift\Models\FlowerOrder;

class NewFlowerOrder extends Notification
{
    use Queueable;

    public $order;

    /**
     * Create a new notification instance.
     */
    public function __construct(FlowerOrder $order)
    {
        $this->order = $order;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject("Yeni Çiçek Siparişi: {$this->order->flower_code}")
                    ->line("Etkinliğiniz için bir çiçek siparişi geldi.")
                    ->line("Gönderen: {$this->order->sender_name}")
                    ->line("Mesaj: {$this->order->message}")
                    ->action('Siparişleri Gör', route('gifts.index'))
                    ->line('Davetlink ailesi.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'sender_name' => $this->order->sender_name,
            'flower_code' => $this->order->flower_code,
            'message' => "{$this->order->sender_name} size çiçek gönderdi!",
        ];
    }
}
