<?php

namespace App\Http\Controllers\FrontendController;

use App\Http\Controllers\Controller;
use App\Mail\SimpleContactMail;
use App\Models\ServiceRequest;
use App\Models\User;
use App\Notifications\NewContactFormNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email',
            'contact' => 'required|string|max:20',
            'message' => 'required|string',
            'source' => 'string|in:homepage,contact'
        ]);

        try {
            // Log au début de la fonction avec plus de détails
            Log::info('Début du traitement du formulaire de contact', [
                'data' => $validated,
                'mail_config' => [
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'encryption' => config('mail.mailers.smtp.encryption'),
                    'username' => config('mail.mailers.smtp.username'),
                ]
            ]);

            // Sauvegarder dans la base de données
            $serviceRequest = ServiceRequest::create([
                'nom' => $validated['nom'],
                'prenom' => $validated['prenom'],
                'email' => $validated['email'],
                'contact' => $validated['contact'],
                'service' => $validated['source'] === 'homepage' ? 'Contact Form (Homepage)' : 'Contact Form (Contact Page)',
                'pack' => 'N/A',
                'message' => $validated['message'],
                'is_read' => false
            ]);

            Log::info('Données sauvegardées dans la base de données', ['id' => $serviceRequest->id]);

            // Configuration SMTP avec vérification des variables d'environnement
            $mailConfig = [
                'transport' => 'smtp',
                'host' => env('MAIL_HOST', 'mail.devcreativ.com'),
                'port' => env('MAIL_PORT', 587),
                'encryption' => env('MAIL_ENCRYPTION', 'tls'),
                'username' => env('MAIL_USERNAME'),
                'password' => env('MAIL_PASSWORD'),
                'timeout' => null,
                'local_domain' => env('MAIL_EHLO_DOMAIN'),
            ];

            // Vérification des configurations critiques
            $requiredConfig = ['host', 'port', 'username', 'password'];
            foreach ($requiredConfig as $config) {
                if (empty($mailConfig[$config])) {
                    Log::error("Configuration SMTP manquante: {$config}");
                    throw new \Exception("Configuration email incomplète. Veuillez contacter l'administrateur.");
                }
            }

            // Application de la configuration
            config(['mail.mailers.smtp' => $mailConfig]);
            config(['mail.from.address' => env('MAIL_FROM_ADDRESS', 'n.yche@devcreativ.com')]);
            config(['mail.from.name' => env('MAIL_FROM_NAME', 'DevCreativ')]);

            Log::info('Configuration SMTP appliquée', ['config' => array_diff_key($mailConfig, ['password' => ''])]);

            // Envoi de l'email avec gestion des erreurs SMTP
            try {
                Mail::to('n.yche@devcreativ.com')
                    ->send(new SimpleContactMail([
                        'nom' => $validated['nom'],
                        'prenom' => $validated['prenom'],
                        'email' => $validated['email'],
                        'contact' => $validated['contact'],
                        'message' => $validated['message'],
                        'source' => $validated['source'] ?? 'contact'
                    ]));
                Log::info('Email envoyé avec succès');
            } catch (\Swift_TransportException $e) {
                Log::error('Erreur SMTP lors de l\'envoi:', [
                    'message' => $e->getMessage(),
                    'code' => $e->getCode()
                ]);
                throw new \Exception('Erreur lors de l\'envoi de l\'email. Veuillez réessayer plus tard.');
            }

            return redirect()->back()->with('success', 'Votre message a été envoyé avec succès !');

        } catch (\Exception $e) {
            Log::error('Erreur lors du traitement du formulaire:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage() ?: 'Une erreur est survenue. Veuillez réessayer plus tard.');
        }
    }
} 