<?php

namespace App\Notifications;

use App\Models\Vendor;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionAlertNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Vendor $vendor,
        public string $stage,
        public string $title,
        public string $message
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->title;
        $isAdmin = $notifiable->hasRole('super-admin');

        $mail = (new MailMessage)
            ->subject($subject)
            ->greeting('Bonjour ' . ($notifiable->name ?: 'utilisateur'))
            ->line($this->message)
            ->line('Boutique : ' . $this->vendor->name)
            ->line('Date de fin d\'abonnement : ' . ($this->vendor->subscription_ends_at ? $this->vendor->subscription_ends_at->format('d/m/Y') : 'Non définie'));

        if ($isAdmin) {
            $mail->line('Cette alerte concerne la supervision de la plateforme et la gestion des boutiques.');
        } else {
            $mail->action('Gérer mon abonnement', url('/vendor/subscription'));
            $mail->line('Merci de renouveler votre abonnement avant la date limite pour éviter la suspension de votre boutique.');
        }

        return $mail;
    }
}
