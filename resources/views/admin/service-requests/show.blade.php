@extends('admin.layouts.dashboard')

@section('title', 'Détails de la Demande')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Détails de la Demande de Service</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.service-requests.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour à la liste
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <th style="width: 200px;">Nom</th>
                                    <td>{{ $serviceRequest->nom }}</td>
                                </tr>
                                <tr>
                                    <th>Prénom</th>
                                    <td>{{ $serviceRequest->prenom }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $serviceRequest->email }}</td>
                                </tr>
                                <tr>
                                    <th>Contact</th>
                                    <td>{{ $serviceRequest->contact }}</td>
                                </tr>
                                <tr>
                                    <th>Service</th>
                                    <td>{{ $serviceRequest->service }}</td>
                                </tr>
                                <tr>
                                    <th>Pack</th>
                                    <td>{{ $serviceRequest->pack }}</td>
                                </tr>
                                <tr>
                                    <th>Date de demande</th>
                                    <td>{{ $serviceRequest->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Message</h5>
                                </div>
                                <div class="card-body">
                                    {{ $serviceRequest->message ?? 'Aucun message' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('admin.service-requests.destroy', $serviceRequest->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette demande ?')">
                            <i class="fas fa-trash"></i> Supprimer la demande
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 