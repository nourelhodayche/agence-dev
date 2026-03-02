<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use App\Mail\ServiceRequestThankYou;
use Illuminate\Support\Facades\Mail;

class ServiceRequestController extends Controller
{
    public function store(Request $request)
    {
        // Validation des données reçues
        $validated = $request->validate([
            'service' => 'required|string|max:255',
            'pack' => 'nullable|string|max:255',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contact' => 'nullable|string|max:50',
            'message' => 'nullable|string',
        ]);

        // Enregistrer la demande dans la base
        $serviceRequest = ServiceRequest::create($validated);

        // Préparer les données à envoyer au mail
        $data = $validated;

        // Envoyer le mail de remerciement au client
        Mail::to($validated['email'])->send(new ServiceRequestThankYou($data));

        // Retour à la page précédente avec message succès
        return redirect()->back()->with('success', 'Votre demande a bien été envoyée. Merci !');
    }
}
