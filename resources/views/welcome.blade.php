@extends('layouts.app')

@section('title', 'Accueil')

@php
    $categories = \App\Models\Category::take(6)->get();
    $featured = \App\Models\Product::with('category')->latest()->take(4)->get();
@endphp

@section('content')
{{-- Hero --}}
<div class="p-5 mb-5 rounded-4 text-white text-center shadow"
     style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);">
    <div style="font-size: 3.5rem;">🛍️</div>
    <h1 class="display-4 fw-bold">Bienvenue sur Shopping</h1>
    <p class="lead mb-4 mx-auto" style="max-width: 560px; opacity: .9;">
        Découvrez nos produits, organisés par catégorie, et ajoutez-les à votre panier en un clic.
    </p>
    <div class="d-flex justify-content-center gap-2 flex-wrap">
        <a href="{{ route('products.index') }}" class="btn btn-light btn-lg fw-semibold">Voir les produits</a>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-light btn-lg">Parcourir les catégories</a>
    </div>
</div>

{{-- Catégories --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 fw-bold mb-0">Nos catégories</h2>
    <a href="{{ route('categories.index') }}" class="text-decoration-none">Tout voir →</a>
</div>

<div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3 mb-5">
    @foreach ($categories as $category)
        <div class="col">
            <a href="{{ route('categories.products', $category) }}" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm overflow-hidden text-center">
                    <img src="{{ $category->image_url }}" alt="{{ $category->name }}"
                         style="height: 110px; object-fit: cover;">
                    <div class="card-body p-2">
                        <span class="fw-semibold text-dark">{{ $category->name }}</span>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

{{-- Produits récents --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 fw-bold mb-0">Nouveautés</h2>
    <a href="{{ route('products.index') }}" class="text-decoration-none">Tout voir →</a>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mb-5">
    @foreach ($featured as $product)
        <div class="col">
            <div class="card h-100 border-0 shadow-sm overflow-hidden">
                <a href="{{ route('products.show', $product) }}">
                    <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}"
                         style="height: 170px; object-fit: cover;">
                </a>
                <div class="card-body">
                    <span class="badge bg-secondary mb-2">{{ $product->category->name }}</span>
                    <h6 class="card-title">{{ $product->name }}</h6>
                    <div class="fw-bold text-primary">{{ number_format($product->price, 2) }} MAD</div>
                </div>
                <div class="card-footer bg-white border-top-0">
                    <a href="{{ route('products.show', $product) }}"
                       class="btn btn-outline-primary btn-sm w-100">Voir le produit</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Points forts --}}
<div class="row row-cols-1 row-cols-md-3 g-3 text-center mb-4">
    <div class="col">
        <div class="p-4 bg-white rounded-3 shadow-sm h-100">
            <div class="fs-1">🗂️</div>
            <h3 class="h6 fw-bold mt-2">Catalogue par catégorie</h3>
            <p class="text-muted small mb-0">Trouvez rapidement ce que vous cherchez.</p>
        </div>
    </div>
    <div class="col">
        <div class="p-4 bg-white rounded-3 shadow-sm h-100">
            <div class="fs-1">🛒</div>
            <h3 class="h6 fw-bold mt-2">Panier simple</h3>
            <p class="text-muted small mb-0">Ajoutez, modifiez les quantités, commandez.</p>
        </div>
    </div>
    <div class="col">
        <div class="p-4 bg-white rounded-3 shadow-sm h-100">
            <div class="fs-1">🔒</div>
            <h3 class="h6 fw-bold mt-2">Compte sécurisé</h3>
            <p class="text-muted small mb-0">Connexion protégée et accès par rôle.</p>
        </div>
    </div>
</div>

@guest
    <p class="text-center text-muted">
        Vous avez déjà un compte ? <a href="{{ route('login') }}">Connectez-vous</a>
        ou <a href="{{ route('register') }}">créez un compte</a>.
    </p>
@endguest
@endsection