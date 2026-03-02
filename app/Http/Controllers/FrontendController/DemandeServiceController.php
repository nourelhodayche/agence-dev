<?php

namespace App\Http\Controllers\FrontendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\DemandeClientMail;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Mail;
use Exception;
use Log;

class DemandeServiceController extends Controller
{
    private $serviceRoutes = [
        'Création de site web' => 'service',
        'Google Ads' => 'serviceOne',
        'Meta Ads' => 'serviceTwo',
        'Community Management' => 'serviceThree',
        'Rebranding' => 'serviceFour'
    ];

    public function index()
    {
        return redirect()->route('service');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email',
            'contact' => 'required|string|max:20',
            'service' => 'required|string',
            'pack' => 'required|string',
            'other_pack' => 'nullable|string',
            'message' => 'nullable|string',
        ]);
        
        // Si pack == Autre → prendre other_pack
        if ($validated['pack'] === 'Autre' && !empty($validated['other_pack'])) {
            $validated['pack'] = $validated['other_pack'];
        }

        try {
            // Créer la demande dans la base de données
            $serviceRequest = ServiceRequest::create([
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'email' => $validated['email'],
                'contact' => $validated['contact'],
                'service' => $validated['service'],
                'pack' => $validated['pack'],
                'message' => $validated['message'] ?? null,
            ]);

            // Configuration SMTP explicite
            config([
                'mail.mailers.smtp.transport' => 'smtp',
                'mail.mailers.smtp.host' => env('MAIL_HOST'),
                'mail.mailers.smtp.port' => env('MAIL_PORT', 587),
                'mail.mailers.smtp.encryption' => env('MAIL_ENCRYPTION', 'tls'),
                'mail.mailers.smtp.username' => env('MAIL_USERNAME'),
                'mail.mailers.smtp.password' => env('MAIL_PASSWORD'),
            ]);

            // Envoyer l'email
            $adminEmail = config('mail.admin_email', env('MAIL_ADMIN_EMAIL', 'admin@devcreativ.com'));
            Mail::to($adminEmail)->send(new DemandeClientMail($serviceRequest));

            // Rediriger vers la page du service appropriée
            $route = $this->serviceRoutes[$validated['service']] ?? 'service';
            return redirect()->route($route)->with('success', 'Votre demande a été envoyée avec succès !');
        } catch (Exception $e) {
            // Log l'erreur pour le débogage
            Log::error('Erreur lors de l\'envoi de l\'email: ' . $e->getMessage());
            
            // La demande est enregistrée même si l'email échoue
            $route = $this->serviceRoutes[$validated['service']] ?? 'service';
            return redirect()->route($route)->with('warning', 'Votre demande a été enregistrée, mais nous avons rencontré un problème technique pour l\'envoi de la notification. Notre équipe en sera informée.');
        }
    }
}
