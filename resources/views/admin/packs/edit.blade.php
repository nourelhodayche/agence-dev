@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Modifier le Pack</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.service-packs.update', $servicePack) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="service_id">Service</label>
                            <select name="service_id" id="service_id" class="form-control" required>
                                @foreach(\App\Models\ServicePack::SERVICES as $service)
                                    <option value="{{ $service }}" {{ $servicePack->service_id == $service ? 'selected' : '' }}>
                                        {{ $service }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="pack_type">Nom du Pack</label>
                            <select name="pack_type" id="pack_type" class="form-control" required>
                         @foreach(\App\Models\ServicePack::PACK_TYPES as $type)
            <option value="{{ $type }}" {{ $servicePack->pack_type == $type ? 'selected' : '' }}>
                {{ $type }}
            </option>
        @endforeach
    </select>
</div>

                        <div class="form-group">
    <label for="price">Prix (€)</label>
    <input type="number" name="price" class="form-control" value="{{ $servicePack->price }}" step="0.01" required>
</div>

                        <div class="form-group">
    <label>Caractéristiques</label>
    <div id="features-container">
        @foreach($servicePack->features as $feature)
            <div class="input-group mb-2">
                <input type="text" name="features[]" class="form-control" value="{{ $feature }}" required>
                <div class="input-group-append">
                    <button type="button" class="btn btn-danger remove-feature">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
<button type="button" class="btn btn-secondary" id="add-feature">
        <i class="fas fa-plus"></i> Ajouter une caractéristique
    </button>
</div>


                        <<div class="form-group">
    <div class="custom-control custom-switch">
        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ $servicePack->is_active ? 'checked' : '' }}>
        <label class="custom-control-label" for="is_active">Pack actif</label>
    </div>
</div>

                        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
<a href="{{ route('admin.service-packs.index') }}" class="btn btn-secondary">Retour</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('features-container');
    const addButton = document.getElementById('add-feature');

    addButton.addEventListener('click', function() {
        const div = document.createElement('div');
        div.className = 'input-group mb-2';
        div.innerHTML = `
            <input type="text" name="features[]" class="form-control" required>
            <div class="input-group-append">
                <button type="button" class="btn btn-danger remove-feature">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        container.appendChild(div);
    });

    container.addEventListener('click', function(e) {
        if (e.target.closest('.remove-feature')) {
            e.target.closest('.input-group').remove();
        }
    });
});
</script>
@endpush
@endsection
