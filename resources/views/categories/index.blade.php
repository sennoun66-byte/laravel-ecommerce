@extends('layouts.app')

@section('title', 'Catégories')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0">Catégories</h1>
        <span class="text-muted small">{{ $categories->count() }} catégorie(s)</span>
    </div>

    @can('access-admin')
        <a href="{{ route('categories.create') }}" class="btn btn-success">+ Ajouter une catégorie</a>
    @endcan
</div>

@if ($categories->isEmpty())
    <div class="alert alert-info">Aucune catégorie n'existe pour le moment.</div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
        @foreach ($categories as $category)
            <div class="col">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <a href="{{ route('categories.products', $category) }}">
                        <img src="{{ $category->image_url }}" class="card-img-top" alt="{{ $category->name }}"
                             style="height: 180px; object-fit: cover;">
                    </a>
                    <div class="card-body">
                        <h5 class="card-title">{{ $category->name }}</h5>
                        <p class="card-text text-muted">{{ $category->description }}</p>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <a href="{{ route('categories.products', $category) }}"
                           class="btn btn-outline-primary btn-sm">Voir les produits</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection