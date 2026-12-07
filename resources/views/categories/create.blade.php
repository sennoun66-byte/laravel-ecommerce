@extends('layouts.app')

@section('title', 'Ajouter une catégorie')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow overflow-hidden">

            {{-- En-tête --}}
            <div class="p-4 text-white d-flex align-items-center gap-3"
                 style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);">
                <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center"
                     style="width: 56px; height: 56px; font-size: 1.8rem;">🗂️</div>
                <div>
                    <h1 class="h4 fw-bold mb-0">Ajouter une catégorie</h1>
                    <div style="opacity: .85;">Organisez vos produits par catégorie</div>
                </div>
            </div>

            {{-- Formulaire --}}
            <div class="card-body p-4">
                <form method="POST" action="{{ route('categories.store') }}">
                    @csrf

                    <div class="form-floating mb-3">
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Nom" required autofocus>
                        <label for="name">Nom de la catégorie</label>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-floating mb-4">
                        <textarea id="description" name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Description" style="height: 140px">{{ old('description') }}</textarea>
                        <label for="description">Description</label>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4">Enregistrer</button>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary btn-lg">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection