@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Gestion des Packs de Services</h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Service</th>
                                <th>Type de Pack</th>
                                <th>Prix</th>
                                <th>Caractéristiques</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($packs as $pack)
                                <tr>
                                    <td>{{ $pack->service->title ?? '—' }}</td>
                                    <td>{{ $pack->pack_type }}</td>
                                    <td>${{ number_format($pack->price, 2) }}</td>
                                    <td>
                                        <ul class="list-unstyled">
                                            @foreach($pack->features as $feature)
                                                <li>• {{ $feature }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.service-packs.edit', $pack) }}"
                                           class="btn btn-primary btn-sm">
                                            Modifier
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
