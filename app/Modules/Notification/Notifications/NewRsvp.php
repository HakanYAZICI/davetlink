<?php


namespace App\Modules\Notification\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Modules\Guest\Models\Guest;
use App\Modules\Event\Models\Event;

class NewRsvp extends Notification
{
    use Queueable;

    public $guest;
    public $event;

    /**
     * Create a new notification instance.
     */
    public function __construct(Guest $guest, Event $event)
    {
        $this->guest = $guest;
        $this->event = $event;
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
        $status = $this->guest->status === 'attending' ? 'Katılıyor' : 'Katılmıyor';

        return (new MailMessage)
                    ->subject("Yeni LCV Yanıtı: {$this->event->title}")
                    ->line("Etkinliğiniz için yeni bir LCV yanıtı geldi.")
                    ->line("Misafir: {$this->guest->name}")
                    ->line("Durum: {$status}")
                    ->action('Detayları Gör', route('guests.index'))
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
            'guest_id' => $this->guest->id,
            'guest_name' => $this->guest->name,
            'event_id' => $this->event->id,
            'status' => $this->guest->status,
            'message' => "{$this->guest->name} yanıt verdi: " . ($this->guest->status === 'attending' ? 'Katılıyor' : 'Katılmıyor'),
        ];
    }
}
