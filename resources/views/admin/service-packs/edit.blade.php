@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Modifier le Pack {{ $servicePack->pack_type }} - {{ $servicePack->service_id }}</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.service-packs.update', $servicePack) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-3">
                            <label for="service_id">Nom du service</label>
                            <input type="text"
                                   class="form-control @error('service_id') is-invalid @enderror"
                                   id="service_id"
                                   name="service_id"
                                   value="{{ old('service_id', $servicePack->service_id) }}"
                                   required>
                            @error('service_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="pack_type">Type de pack</label>
                            <input type="text"
                                   class="form-control @error('pack_type') is-invalid @enderror"
                                   id="pack_type"
                                   name="pack_type"
                                   value="{{ old('pack_type', $servicePack->pack_type) }}"
                                   required>
                            @error('pack_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="price">Prix</label>
                            <input type="number"
                                   class="form-control @error('price') is-invalid @enderror"
                                   id="price"
                                   name="price"
                                   value="{{ old('price', $servicePack->price) }}"
                                   step="0.01"
                                   required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Caractéristiques</label>
                            <div id="features-container">
                                @foreach($servicePack->features as $index => $feature)
                                    <div class="input-group mb-2 feature-row">
                                        <input type="text"
                                               class="form-control @error('features.'.$index) is-invalid @enderror"
                                               name="features[]"
                                               value="{{ old('features.'.$index, $feature) }}"
                                               required>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-danger remove-feature">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                        @error('features.'.$index)
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-secondary" id="add-feature">
                                Ajouter une caractéristique
                            </button>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                            <a href="{{ route('admin.service-packs.index') }}" class="btn btn-secondary">Annuler</a>
                        </div>

                        <div class="form-check mb-3 mt-3">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ old('is_active', $servicePack->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active"> Activer ce pack </label>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('#add-feature').click(function() {
        var newFeature = `<div class="input-group mb-2 feature-row">
            <input type="text" class="form-control" name="features[]" required>
            <div class="input-group-append">
                <button type="button" class="btn btn-danger remove-feature">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>`;
        $('#features-container').append(newFeature);
    });

    $('#features-container').on('click', '.remove-feature', function() {
        if($('#features-container .feature-row').length > 1){
            $(this).closest('.feature-row').remove();
        } else {
            alert("Au moins une caractéristique est requise.");
        }
    });
});
</script>
@endpush

@endsection
