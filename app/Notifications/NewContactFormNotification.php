<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ServiceRequest;

class NewContactFormNotification extends Notification
{
    use Queueable;

    protected $serviceRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct(ServiceRequest $serviceRequest)
    {
        $this->serviceRequest = $serviceRequest;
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
        $message = new MailMessage;
        $message->subject('🔔 Nouvelle demande de contact - DevCreativ')
            ->greeting('Bonjour!')
            ->line('Vous avez reçu un nouveau message depuis le formulaire de contact.')
            ->line('Détails du contact :')
            ->line('Nom : ' . $this->serviceRequest->nom)
            ->line('Prénom : ' . $this->serviceRequest->prenom)
            ->line('Email : ' . $this->serviceRequest->email)
            ->line('Téléphone : ' . $this->serviceRequest->contact)
            ->line('Message : ' . $this->serviceRequest->message)
            ->action('Voir dans le tableau de bord', url('/admin/service-requests'))
            ->line('Merci d\'utiliser nos services!');

        return $message;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'service_request_id' => $this->serviceRequest->id,
            'nom' => $this->serviceRequest->nom,
            'prenom' => $this->serviceRequest->prenom,
            'email' => $this->serviceRequest->email,
            'contact' => $this->serviceRequest->contact,
            'message' => $this->serviceRequest->message,
        ];
    }
}
