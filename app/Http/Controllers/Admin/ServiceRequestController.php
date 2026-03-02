<?php

namespace App\Http\Controllers\Admin;

use App\Mail\ServiceRequestThankYou;
use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ServiceRequestController extends Controller
{
    public function index()
    {
        $serviceRequests = ServiceRequest::latest()->paginate(10);
        return view('admin.service-requests.index', compact('serviceRequests'));
    }

    public function show(ServiceRequest $serviceRequest)
    {
        return view('admin.service-requests.show', compact('serviceRequest'));
    }

    public function destroy(ServiceRequest $serviceRequest)
    {
        $serviceRequest->delete();
        return redirect()->route('admin.service-requests.index')
            ->with('success', 'La demande de service a été supprimée avec succès.');
    }

    public function markAsRead(ServiceRequest $serviceRequest)
    {
        $serviceRequest->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    public function getUnreadCount()
    {
        $count = ServiceRequest::where('is_read', false)->count();
        return response()->json(['count' => $count]);
    }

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

        // Sauvegarder en base
        $serviceRequest = ServiceRequest::create($validated);

        // Envoyer mail de remerciement au client
        Mail::to($validated['email'])->send(new ServiceRequestThankYou($validated));

        // Rediriger avec un message succès
        return redirect()->back()->with('success', 'Votre demande a bien été envoyée. Merci !');
    }
}
