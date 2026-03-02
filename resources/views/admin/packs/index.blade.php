@extends('layouts.admin') {{-- Change selon ton layout --}}

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Liste des Packs</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="mb-3 text-end">
        <a href="{{ route('admin.service-packs.create') }}" class="btn btn-primary">+ Ajouter un nouveau pack</a>
    </div>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom du service</th>
                <th>Type de pack</th>
                <th>Prix</th>
                <th>Actif ?</th>
                <th>Fonctionnalités</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($packs as $pack)
                <tr>
                    <td>{{ $pack->id }}</td>
                    <td>{{ $pack->service_id }}</td>
                    <td>{{ $pack->pack_type }}</td>
                    <td>{{ number_format($pack->price, 2) }} €</td>
                    <td>
                        @if ($pack->is_active)
                            <span class="badge bg-success">Oui</span>
                        @else
                            <span class="badge bg-secondary">Non</span>
                        @endif
                    </td>
                    <td>
                        <ul class="mb-0">
                            @foreach ($pack->features as $feature)
                                <li>{{ $feature }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <a href="{{ route('admin.service-packs.edit', $pack) }}" class="btn btn-sm btn-warning">Modifier</a>

                        <form action="{{ route('admin.service-packs.destroy', $pack) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer ce pack ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Aucun pack disponible.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
