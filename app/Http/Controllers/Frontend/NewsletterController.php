<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        Log::info('Tentative d\'inscription à la newsletter', ['email' => $request->email]);
        DB::beginTransaction();
        try {
            $validated = $request->validate(['email' => 'required|email|unique:newsletters,email']);
            $newsletter = Newsletter::create(['email' => $request->email, 'is_active' => true]);
            // 💌 ENVOI DE MAIL À L’ADMIN
            Mail::raw("📬 Un nouvel utilisateur s'est abonné à la newsletter : {$newsletter->email}", function ($message) {
                $message->to('n.yche@devcreativ.com')
                    // Remplace ceci par ton adresse admin réelle
                    ->subject('Nouvel abonnement à la newsletter');
            });
            Log::info('Newsletter créée avec succès', ['id' => $newsletter->id]);
            DB::commit();
            return redirect()->back()->with('success', 'Vous êtes maintenant inscrit à notre newsletter!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::error('Erreur de validation', ['email' => $request->email, 'errors' => $e->errors()]);
            return redirect()->back()->with('error', 'Email invalide ou déjà inscrit.')->withErrors($e->errors())->withInput();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            Log::error('Erreur SQL', ['email' => $request->email, 'message' => $e->getMessage(), 'code' => $e->getCode()]);
            return redirect()->back()->with('error', 'Erreur lors de l\'enregistrement dans la base de données.')->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur inattendue', ['email' => $request->email, 'message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return redirect()->back()->with('error', 'Une erreur inattendue est survenue.')->withInput();
        }
    }
    public function index()
    {
        $subscribers = Newsletter::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.newsletter.index', compact('subscribers'));
    }
    public function unsubscribe($id)
    {
        $subscriber = Newsletter::findOrFail($id);
        $subscriber->update(['is_active' => false]);
        return redirect()->back()->with('success', 'Abonné désactivé avec succès');
    }

    public function toggleActive($id)
    {
        $newsletter = Newsletter::findOrFail($id);
        $newsletter->is_active = !$newsletter->is_active;
        $newsletter->save();
        return redirect()->back()->with('success', 'Statut mis à jour avec succès.');
    }
}

// public function export()
// {
//     // Code de l'export (par exemple CSV, Excel, etc.)
//     return response()->download(storage_path('exports/newsletters.csv'));
// }
