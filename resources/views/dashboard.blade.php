@extends('layouts.app')

@section('title', 'Tableau de bord')

@php
    $user = auth()->user();
    $myOrders = \App\Models\Order::where('user_id', $user->id)->count();
@endphp

@section('content')
{{-- En-tête profil --}}
<div class="p-4 mb-4 rounded-4 text-white shadow d-flex align-items-center gap-3 flex-wrap"
     style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);">
    <div class="rounded-circle bg-white text-primary fw-bold d-flex align-items-center justify-content-center"
         style="width: 72px; height: 72px; font-size: 2rem;">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </div>
    <div class="flex-grow-1">
        <h1 class="h3 fw-bold mb-1">Bienvenue, {{ $user->name }} 👋</h1>
        <div style="opacity: .9;">{{ $user->email }}</div>
    </div>
    @can('access-admin')
        <span class="badge bg-warning text-dark fs-6">Administrateur</span>
    @else
        <span class="badge bg-light text-primary fs-6">Client</span>
    @endcan
</div>

{{-- Statistiques --}}
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 mb-4">
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="fs-2">📦</div>
                <div class="text-muted small">Produits disponibles</div>
                <div class="h3 fw-bold mb-0">{{ \App\Models\Product::count() }}</div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="fs-2">🗂️</div>
                <div class="text-muted small">Catégories</div>
                <div class="h3 fw-bold mb-0">{{ \App\Models\Category::count() }}</div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="fs-2">🧾</div>
                <div class="text-muted small">Mes commandes</div>
                <div class="h3 fw-bold mb-0">{{ $myOrders }}</div>
            </div>
        </div>
    </div>
    @can('access-admin')
        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="fs-2">👥</div>
                    <div class="text-muted small">Utilisateurs</div>
                    <div class="h3 fw-bold mb-0">{{ \App\Models\User::count() }}</div>
                </div>
            </div>
        </div>
    @endcan
</div>

{{-- Actions rapides --}}
<h2 class="h5 fw-bold mb-3">Actions rapides</h2>
<div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('products.index') }}" class="btn btn-primary">🛍️ Voir les produits</a>
    <a href="{{ route('cart.index') }}" class="btn btn-outline-primary">🛒 Mon panier</a>
    <a href="{{ route('categories.index') }}" class="btn btn-outline-primary">🗂️ Catégories</a>

    @can('access-admin')
        <a href="{{ url('/admin') }}" class="btn btn-warning">⚙️ Administration</a>
        <a href="{{ route('products.create') }}" class="btn btn-outline-success">+ Nouveau produit</a>
    @endcan
</div>
@endsection