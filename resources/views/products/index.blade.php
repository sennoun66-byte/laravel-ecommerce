@extends('layouts.app')

@section('title', 'Produits')

@php
    $categories = \App\Models\Category::orderBy('name')->get();
    $hasFilters = request()->filled('q') || request()->filled('category') || request()->filled('sort');
@endphp

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h3 fw-bold mb-0">Produits</h1>
        <span class="text-muted small">{{ $products->total() }} produit(s) trouvé(s)</span>
    </div>

    <div class="d-flex gap-2">
        @can('access-admin')
            <a href="{{ route('products.create') }}" class="btn btn-success">+ Ajouter un produit</a>
        @endcan
        <a href="{{ route('cart.index') }}" class="btn btn-outline-primary">🛒 Voir le panier</a>
    </div>
</div>

{{-- Barre de recherche et filtres --}}
<form method="GET" action="{{ route('products.index') }}" class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-lg-5">
                <label for="q" class="form-label small text-muted mb-1">Recherche</label>
                <div class="input-group">
                    <span class="input-group-text bg-white">🔍</span>
                    <input type="text" id="q" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Nom ou description du produit...">
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <label for="category" class="form-label small text-muted mb-1">Catégorie</label>
                <select id="category" name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">Toutes les catégories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-sm-6 col-lg-2">
                <label for="sort" class="form-label small text-muted mb-1">Trier par</label>
                <select id="sort" name="sort" class="form-select" onchange="this.form.submit()">
                    <option value="">Par défaut</option>
                    <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                    <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
                    <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Nom (A-Z)</option>
                </select>
            </div>

            <div class="col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">Rechercher</button>
                @if ($hasFilters)
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary"
                       title="Réinitialiser">✕</a>
                @endif
            </div>
        </div>
    </div>
</form>

@if ($products->isEmpty())
    <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-5">
            <div class="fs-1 mb-2">🔎</div>
            @if ($hasFilters)
                <h2 class="h5 fw-bold">Aucun résultat</h2>
                <p class="text-muted mb-3">Essayez un autre mot-clé ou une autre catégorie.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Réinitialiser les filtres</a>
            @else
                <h2 class="h5 fw-bold">Aucun produit pour le moment</h2>
                <p class="text-muted mb-0">Revenez bientôt.</p>
            @endif
        </div>
    </div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
        @foreach ($products as $product)
            <div class="col">
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <a href="{{ route('products.show', $product) }}">
                        <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}"
                             style="height: 200px; object-fit: cover;">
                    </a>

                    <div class="card-body">
                        <span class="badge bg-secondary mb-2">{{ $product->category->name }}</span>
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="fs-5 fw-bold text-primary mb-0">{{ number_format($product->price, 2) }} MAD</p>
                    </div>

                    <div class="card-footer bg-white border-top-0">
                        <form method="POST" action="{{ route('cart.add') }}" class="d-flex gap-2 mb-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="number" name="quantity" value="1" min="1"
                                   class="form-control form-control-sm" style="max-width: 80px">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1">Ajouter au panier</button>
                        </form>

                        <div class="d-flex gap-2">
                            <a href="{{ route('products.show', $product) }}"
                               class="btn btn-outline-secondary btn-sm">Voir</a>

                            @can('update', $product)
                                <a href="{{ route('products.edit', $product) }}"
                                   class="btn btn-outline-warning btn-sm">Modifier</a>
                            @endcan

                            @can('delete', $product)
                                <form method="POST" action="{{ route('products.destroy', $product) }}"
                                      onsubmit="return confirm('Supprimer ce produit ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Supprimer</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection