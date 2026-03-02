@extends('admin.layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Bienvenue {{ Auth::user()->name }}</h5>
                    <p class="card-text">Vous êtes connecté en tant qu'administrateur.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Services</div>
                <div class="card-body">
                    <h5 class="card-title">Gestion des services</h5>
                    <p class="card-text">Gérez les services proposés.</p>
                    <br>
                    <a href="{{ route('admin.services.index') }}"class="btn btn-light">Accéder</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Packs</div>
                <div class="card-body">
                    <h5 class="card-title">Gestion des Packs</h5>
                    <p class="card-text">Gérez les packs des services proposés.</p>
                    <a href="{{ route('admin.service-packs.index') }}" class="btn btn-light">Accéder</a>
                </div>
            </div>
        </div>


        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-header">Demandes de Service</div>
                <div class="card-body">
                    <h5 class="card-title">Demandes de Service</h5>
                    <p class="card-text">Gérez les demandes de service reçues.</p>
                    <a href="{{ route('admin.service-requests.index') }}" class="btn btn-light">Accéder</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-header">Newsletter</div>
                <div class="card-body">
                    <h5 class="card-title">Gestion de Newsletter</h5>
                    <p class="card-text">Gérer les Abonnés à la Newsletter</p>
                    <a href="{{ route('admin.newsletter.index') }}" class="btn btn-light">Accéder</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-pink mb-3">
                <div class="card-header">Statistiques</div>
                <div class="card-body">
                    <h5 class="card-title">Consulter les Statistiques</h5>
                    <p class="card-text">Voir, Analyser ET Suivre les Données</p>
                    <a href="{{ route('admin.statistics') }}" class="btn btn-light">Accéder</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-pink {
  background-color: #e83e8c !important; /* un rose vif */
  color: white !important;
}
</style>

{{-- statistics --}}
{{-- <div class="row">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Services</h5>
                <p class="card-text">{{ $services_count }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Packs</h5>
                <p class="card-text">{{ $packs_count }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Demandes</h5>
                <p class="card-text">{{ $demandes_count }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h5 class="card-title">Messages</h5>
                <p class="card-text">{{ $contacts_count }}</p>
            </div>
        </div>
    </div>
</div> --}}


{{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<canvas id="requestsChart" height="100"></canvas>

<script>
    const ctx = document.getElementById('requestsChart').getContext('2d');

    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartData['labels']),
            datasets: [
                {
                    label: 'Demandes de services',
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    data: @json($chartData['demandes']),
                },
                {
                    label: 'Messages de contact',
                    backgroundColor: 'rgba(255, 99, 132, 0.6)',
                    data: @json($chartData['contacts']),
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Évolution des demandes et contacts par mois'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script> --}}


@endsection
