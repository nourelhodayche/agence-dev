<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Mail\NewsletterEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class NewsletterController extends Controller
{
    public function index()
    {
        $subscribers = Newsletter::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.newsletter.index', compact('subscribers'));
    }

    public function unsubscribe($id)
    {
        try {
            $subscriber = Newsletter::findOrFail($id);
            $subscriber->update(['is_active' => false]);
            return redirect()->back()->with('success', 'Abonné désactivé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la désactivation.');
        }
    }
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
    public function destroy($id)
    {
        try {
            $subscriber = Newsletter::findOrFail($id);
            $subscriber->delete();
            return redirect()->back()->with('success', 'Abonné supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la suppression.');
        }
    }
    public function toggleActive($id)
    {
        try {
            $subscriber = Newsletter::findOrFail($id);
            $subscriber->is_active = !$subscriber->is_active;
            $subscriber->save();
            return redirect()->back()->with('success', 'Statut de l’abonné mis à jour avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la mise à jour.');
        }
    }
    public function export()
    {
        $subscribers = Newsletter::select('id', 'email', 'is_active', 'created_at')->get();
        $fileName = 'subscribers_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=\"$fileName\"",];
        $callback = function () use ($subscribers) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Email', 'Statut', 'Date']);
            foreach ($subscribers as $subscriber) {
                fputcsv($handle, [$subscriber->id, $subscriber->email, $subscriber->is_active ? 'Actif' : 'Inactif', $subscriber->created_at->format('Y-m-d H:i'),]);
            }
            fclose($handle);
        };
        return response()->stream($callback, 200, $headers);
    }
    public function sendEmail(Request $request)
    {
        $request->validate(['subject' => 'required|string', 'message' => 'required|string', 'attachment' => 'nullable|file|max:10240']);
        $attachment = $request->hasFile('attachment') ? $request->file('attachment') : null;
        $subscribers = Newsletter::where('is_active', true)->pluck('email');
        foreach ($subscribers as $email) {
            Mail::to($email)->send(new NewsletterEmail($request->subject, $request->message, $attachment));
        }
        return redirect()->back()->with('success', 'Email envoyé à tous les abonnés actifs.');
    }
}
