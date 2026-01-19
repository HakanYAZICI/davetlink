<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Product;

class BankTransferInstructionsNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $product;
    public $amount;

    /**
     * Create a new notification instance.
     */
    public function __construct(Product $product, $amount)
    {
        $this->product = $product;
        $this->amount = $amount;
    }

    /**
     * Get the notification's delivery channels.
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
            ->subject('Havale Bilgileri - DavetLink')
            ->view('emails.bank-transfer', [
                'user' => $notifiable,
                'product' => $this->product,
                'amount' => $this->amount,
            ]);
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'product' => $this->product->name,
            'amount' => $this->amount,
        ];
    }
}
