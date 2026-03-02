@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Ajouter un Service</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.services.index') }}" class="btn btn-default">
                            <i class="fas fa-arrow-left"></i> Retour
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="title">Titre du service <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title') }}" 
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="10" 
                                      required>{{ old('description') }}</textarea>
                            <small class="form-text text-muted">
                                Utilisez * au début de chaque ligne pour les points de la liste.
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="icon">Icône</label>
                            <input type="file" 
                                   class="form-control-file @error('icon') is-invalid @enderror" 
                                   id="icon" 
                                   name="icon">
                            <small class="form-text text-muted">
                                Format accepté : JPG, PNG, GIF, SVG. Taille maximale : 2MB
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="redirect_route">Route de redirection <span class="text-danger">*</span></label>
                            <select class="form-control @error('redirect_route') is-invalid @enderror" 
                                    id="redirect_route" 
                                    name="redirect_route" 
                                    required>
                                <option value="">Sélectionnez une route</option>
                                <option value="service" {{ old('redirect_route') == 'service' ? 'selected' : '' }}>
                                    Service (Création de site web)
                                </option>
                                <option value="serviceOne" {{ old('redirect_route') == 'serviceOne' ? 'selected' : '' }}>
                                    Service One (Google Ads)
                                </option>
                                <option value="serviceTwo" {{ old('redirect_route') == 'serviceTwo' ? 'selected' : '' }}>
                                    Service Two (Meta Ads)
                                </option>
                                <option value="serviceThree" {{ old('redirect_route') == 'serviceThree' ? 'selected' : '' }}>
                                    Service Three (Community Management)
                                </option>
                                <option value="serviceFour" {{ old('redirect_route') == 'serviceFour' ? 'selected' : '' }}>
                                    Service Four (Rebranding)
                                </option>
                                <option value="serviceDetails" {{ old('redirect_route') == 'serviceDetails' ? 'selected' : '' }}>
                                    Service Details (Maintenance)
                                </option>
                            </select>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" 
                                       class="custom-control-input" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1" 
                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">Service actif</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 