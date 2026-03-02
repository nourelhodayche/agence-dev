<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServicePack;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ServicePackController extends Controller
{
    public function index()
    {
        $packs = ServicePack::with('service')->get();
        return view('admin.service-packs.index', compact('packs'));
    }

    public function create()
    {
        $services = Service::all();
        return view('admin.service-packs.create', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'pack_type' => 'required|string',
            'price' => 'required|numeric',
            'features' => 'required|array'
        ]);

        $validated['is_active'] = $request->has('is_active');

        $validated['features'] = array_filter($validated['features'], function ($feature) {
            return !empty(trim($feature));
        });

        ServicePack::create($validated);

        return redirect()->route('admin.service-packs.index')->with('success', 'Pack créé avec succès');
    }

    public function edit(ServicePack $servicePack)
    {
        $services = Service::all();
        return view('admin.service-packs.edit', compact('servicePack', 'services'));
    }

    public function update(Request $request, ServicePack $servicePack)
    {
        Log::info('Données reçues:', $request->all());

        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'pack_type' => 'required|string',
            'price' => 'required|numeric',
            'features' => 'required|array'
        ]);

        $validated['is_active'] = $request->has('is_active');

        if (is_array($validated['features'])) {
            $validated['features'] = array_filter($validated['features'], function ($feature) {
                return !empty(trim($feature));
            });

            Log::info('Features après filtrage:', ['features' => $validated['features']]);
        }

        try {
            Log::info('État du modèle avant mise à jour:', $servicePack->toArray());
            $result = $servicePack->update($validated);
            Log::info('Résultat de la mise à jour:', ['success' => $result]);
            Log::info('État du modèle après mise à jour:', $servicePack->fresh()->toArray());

            return redirect()->route('admin.service-packs.index')->with('success', 'Pack mis à jour avec succès');
        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->withInput()->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }

    public function destroy(ServicePack $servicePack)
    {
        $servicePack->delete();
        return redirect()->route('admin.service-packs.index')->with('success', 'Pack supprimé avec succès');
    }
}
