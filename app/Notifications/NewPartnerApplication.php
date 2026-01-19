<?php

namespace App\Notifications;

use App\Models\PartnerApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewPartnerApplication extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public PartnerApplication $application
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $typeLabel = $this->application->partner_type_label;
        
        return (new MailMessage)
            ->subject('🤝 Yeni Partner Başvurusu: ' . $this->application->company_name)
            ->greeting('Merhaba!')
            ->line("Yeni bir {$typeLabel} başvurusu alındı.")
            ->line("**Şirket:** {$this->application->company_name}")
            ->line("**İletişim:** {$this->application->contact_name}")
            ->line("**E-posta:** {$this->application->email}")
            ->line("**Telefon:** {$this->application->phone}")
            ->action('Başvuruyu İncele', url('/admin/partner-applications/' . $this->application->id))
            ->line('Lütfen başvuruyu en kısa sürede değerlendirin.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_partner_application',
            'application_id' => $this->application->id,
            'company_name' => $this->application->company_name,
            'partner_type' => $this->application->partner_type,
            'message' => "Yeni partner başvurusu: {$this->application->company_name}",
        ];
    }
}
