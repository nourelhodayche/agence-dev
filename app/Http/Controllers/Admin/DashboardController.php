<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServicePack;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Newsletter;

class DashboardController extends Controller
{
    public function index()
    {
        $services_count = Service::count();
        $packs_count = ServicePack::count();
        $demandes_count = ServiceRequest::where('pack', '!=', 'N/A')->count();
        $contacts_count = ServiceRequest::where('pack', '=', 'N/A')->count();
        $newsletter_count = Newsletter::count();

        // Ne PAS calculer ni passer $chartData
        return view('admin.dashboard', compact(
            'services_count',
            'packs_count',
            'demandes_count',
            'contacts_count'
        ));
    }


    public function statistics()
    {
        $services_count = Service::count();
        $packs_count = ServicePack::count();
        $demandes_count = ServiceRequest::where('pack', '!=', 'N/A')->count();
        $contacts_count = ServiceRequest::where('pack', '=', 'N/A')->count();
        $newsletter_count = Newsletter::count();

        $stats = DB::table('service_requests')
            ->selectRaw("MONTH(created_at) as month")
            ->selectRaw("SUM(CASE WHEN pack = 'N/A' THEN 1 ELSE 0 END) as contacts")
            ->selectRaw("SUM(CASE WHEN pack != 'N/A' THEN 1 ELSE 0 END) as demandes")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $labels = [];
        $demandes = [];
        $contacts = [];

        foreach ($stats as $stat) {
            $labels[] = Carbon::create(null, $stat->month, 1)->format('F');
            $demandes[] = (int) $stat->demandes;
            $contacts[] = (int) $stat->contacts;
        }

        $chartData = [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Demandes',
                    'backgroundColor' => '#4e73df',
                    'data' => $demandes,
                ],
                [
                    'label' => 'Contacts',
                    'backgroundColor' => '#e74a3b',
                    'data' => $contacts,
                ]
            ],
        ];

        // Récupérer le nombre de demandes par pack (hors 'N/A')
        $demandeParPack = DB::table('service_requests')
            ->select('pack', DB::raw('count(*) as total'))
            ->where('pack', '!=', 'N/A')
            ->groupBy('pack')
            ->get();

        $demandeParPack = DB::table('service_requests')
            ->select('pack', DB::raw('count(*) as total'))
            ->where('pack', '!=', 'N/A')
            ->groupBy('pack')
            ->get();

        // Traduire les noms de pack vers Pack A/B/C
        $translatedPacks = [
            'basic' => 'Pack A',
            'premium' => 'Pack B',
            'pro' => 'Pack C',
        ];

        $packLabels = [];
        $packCounts = [];

        foreach ($demandeParPack as $item) {
            $packLabels[] = $translatedPacks[$item->pack] ?? $item->pack; // fallback si non traduit
            $packCounts[] = $item->total;
        }


        // Top 3 services les plus demandés
        $topServices = DB::table('service_requests')
            ->join('services', 'service_requests.service', '=', 'services.title')
            ->select('services.title', DB::raw('count(*) as total'))
            ->groupBy('services.title')
            ->orderByDesc('total')
            ->limit(3)
            ->get();

        $topServiceLabels = $topServices->pluck('title');
        $topServiceCounts = $topServices->pluck('total');


        $newsletter_count = DB::table('newsletters')->count();

        // Newsletter par mois
        $newsletterStats = DB::table('newsletters')
            ->selectRaw("MONTH(created_at) as month, count(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $newsletterLabels = [];
        $newsletterData = [];

        foreach ($newsletterStats as $stat) {
            $newsletterLabels[] = Carbon::create(null, $stat->month, 1)->format('F');
            $newsletterData[] = $stat->total;
        }


        // Exemple avec une colonne is_active (bool)
        $activeSubscribers = DB::table('newsletters')->where('is_active', 1)->count();
        $inactiveSubscribers = DB::table('newsletters')->where('is_active', 0)->count();

        // Heures les plus actives de la journée
        $hourStats = DB::table('service_requests')
            ->selectRaw("HOUR(created_at) as hour, count(*) as total")
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        // Initialiser tableau de 0 à 23
        $hourLabels = range(0, 23);
        $hourCounts = array_fill(0, 24, 0);

        foreach ($hourStats as $item) {
            $hourCounts[$item->hour] = $item->total;
        }


        // Passe les données à la vue
        return view('admin.statistics', compact(
            'services_count',
            'packs_count',
            'demandes_count',
            'contacts_count',
            'newsletter_count',
            'chartData',
            'packLabels',
            'packCounts',
            'topServiceCounts',
            'topServiceLabels',
            'newsletterLabels',
            'newsletterData',
            'activeSubscribers',
            'inactiveSubscribers',
            'hourLabels',
            'hourCounts'
        ));
    }
}
