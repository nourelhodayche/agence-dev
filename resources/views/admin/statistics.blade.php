@extends('admin.layouts.app')

@section('content')

<div class="container-fluid"> <h1 class="mb-4">Tableau de Bord - Statistiques</h1>
    <div class="row">

    {{-- Bloc Infos Rapides --}}
    {{-- <div class="col-md-2 mb-3">
        <div class="card text-white bg-primary h-100 shadow">
            <div class="card-body">
                <h5 class="card-title">Services</h5>
                <p class="card-text display-6">{{ $services_count }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-3">
        <div class="card text-white bg-success h-100 shadow">
            <div class="card-body">
                <h5 class="card-title">Packs</h5>
                <p class="card-text display-6">{{ $packs_count }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-3">
        <div class="card text-white bg-info h-100 shadow">
            <div class="card-body">
                <h5 class="card-title">Demandes</h5>
                <p class="card-text display-6">{{ $demandes_count }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-3">
        <div class="card text-white bg-warning h-100 shadow">
            <div class="card-body">
                <h5 class="card-title">Contacts</h5>
                <p class="card-text display-6">{{ $contacts_count }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-2 mb-3">
        <div class="card text-white bg-danger h-100 shadow">
            <div class="card-body">
                <h5 class="card-title">Newsletter</h5>
                <p class="card-text display-6">{{ $newsletter_count }}</p>
            </div>
        </div>
    </div>

</div> --}}

{{-- Global Stats --}}
<div class="row mt-4">
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">Statistiques globales</h5>
                <canvas id="globalStatsChart" height="200"></canvas>
            </div>
        </div>
    </div>

    {{-- Demandes par pack --}}
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">Répartition des demandes par pack</h5>
                <canvas id="demandesParPackChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Top services --}}
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">Top 3 services les plus demandés</h5>
                <canvas id="topServicesChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Heures les plus actives --}}

<div class="row"> <div class="col-md-12 mb-4"> <div class="card shadow"> <div class="card-body"> <h5 class="card-title">Heures les plus actives de la journée</h5>
     <canvas id="hourlyChart" height="100"></canvas>
    </div> </div> </div> </div>

{{-- Newsletter et évolution demandes/contacts --}}
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">Évolution des abonnés Newsletter</h5>
                <canvas id="newsletterChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">Évolution des demandes et contacts</h5>
                <canvas id="chart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>


</div> @endsection
@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <script> const ctxGlobal = document.getElementById('globalStatsChart').getContext('2d');
 new Chart(ctxGlobal, { type: 'bar', data: { labels: ['Services', 'Packs', 'Demandes', 'Contacts', 'Newsletter'], datasets: [{ label: 'Total', backgroundColor: ['#FFB6C1', '#F08080', '#6A5ACD', '#FF6347', '#DA70D6'], data: [ {{ $services_count }}, {{ $packs_count }}, {{ $demandes_count }}, {{ $contacts_count }}, {{ $newsletter_count }} ], }] },
 options: { scales: { y: { beginAtZero: true } } } });
 const ctxPack = document.getElementById('demandesParPackChart').getContext('2d');
 new Chart(ctxPack, { type: 'pie', data: { labels: @json($packLabels), datasets: [{ data: @json($packCounts), backgroundColor: ['#F08080', '#6A5ACD', '#FF6347', '#FFB6C1', '#DA70D6'], }] } });
 const ctxTopServices = document.getElementById('topServicesChart').getContext('2d'); new Chart(ctxTopServices, { type: 'bar', data: { labels: @json($topServiceLabels), datasets: [{ label: 'Nombre de demandes', backgroundColor: '#1cc88a', data: @json($topServiceCounts), }] }, options: { scales: { y: { beginAtZero: true } } } });
 const ctxNewsletter = document.getElementById('newsletterChart').getContext('2d'); new Chart(ctxNewsletter, { type: 'line', data: { labels: @json($newsletterLabels), datasets: [{ label: 'Abonnés Newsletter', backgroundColor: 'rgba(78, 115, 223, 0.5)', borderColor: '#4e73df', fill: true, data: @json($newsletterData), tension: 0.3 }] }, options: { scales: { y: { beginAtZero: true } } } });
 const ctxCombined = document.getElementById('chart').getContext('2d'); new Chart(ctxCombined, { type: 'bar', data: @json($chartData), options: { scales: { y: { beginAtZero: true } } } });
 const ctxHourly = document.getElementById('hourlyChart').getContext('2d'); new Chart(ctxHourly, { type: 'bar', data: { labels: @json(array_map(fn($h) => $h . 'h', $hourLabels)), datasets: [{ label: 'Demandes reçues', data: @json($hourCounts), backgroundColor: '#36b9cc' }] }, options: { scales: { y: { beginAtZero: true } } } });
//   Note importante : La fonction array_map(fn($h) => $h . 'h', $hourLabels) est une astuce PHP pour afficher "0h", "1h", ..., "23h" directement côté Blade.
  </script>
@endsection
