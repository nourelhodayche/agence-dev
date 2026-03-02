<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;
use App\Models\ServiceRequest;

class NewServiceRequest extends Notification implements ShouldQueue
{
    use Queueable;

    protected $serviceRequest;

    public function __construct(ServiceRequest $serviceRequest)
    {
        $this->serviceRequest = $serviceRequest;
    }

    public function via($notifiable)
    {
        return ['broadcast', 'database'];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'id' => $this->serviceRequest->id,
            'title' => 'Nouvelle demande de service',
            'message' => "Nouvelle demande de {$this->serviceRequest->service} par {$this->serviceRequest->nom} {$this->serviceRequest->prenom}",
            'created_at' => $this->serviceRequest->created_at->format('d/m/Y H:i')
        ]);
    }

    public function toArray($notifiable)
    {
        return [
            'service_request_id' => $this->serviceRequest->id,
            'title' => 'Nouvelle demande de service',
            'message' => "Nouvelle demande de {$this->serviceRequest->service} par {$this->serviceRequest->nom} {$this->serviceRequest->prenom}"
        ];
    }
} 