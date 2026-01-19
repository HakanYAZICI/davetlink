<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RsvpReceivedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $guestName;
    public $guestStatus;
    public $guestCount;
    public $eventTitle;
    public $eventSlug;

    /**
     * Create a new notification instance.
     */
    public function __construct($guestName, $guestStatus, $guestCount, $eventTitle, $eventSlug)
    {
        $this->guestName = $guestName;
        $this->guestStatus = $guestStatus;
        $this->guestCount = $guestCount;
        $this->eventTitle = $eventTitle;
        $this->eventSlug = $eventSlug;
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
            ->subject('Yeni RSVP Aldınız! - ' . $this->eventTitle)
            ->view('emails.rsvp-received', [
                'user' => $notifiable,
                'guestName' => $this->guestName,
                'guestStatus' => $this->guestStatus,
                'guestCount' => $this->guestCount,
                'eventTitle' => $this->eventTitle,
                'eventSlug' => $this->eventSlug,
            ]);
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'guest_name' => $this->guestName,
            'status' => $this->guestStatus,
            'event' => $this->eventTitle,
        ];
    }
}
