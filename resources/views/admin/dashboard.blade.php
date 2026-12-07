@extends('layouts.app')

@section('title', 'Administration')

@php
    $productsCount = \App\Models\Product::count();
    $categoriesCount = \App\Models\Category::count();
    $usersCount = \App\Models\User::count();
    $ordersCount = \App\Models\Order::count();

    $lowStock = \App\Models\Product::with('category')->where('stock', '<=', 10)->orderBy('stock')->take(5)->get();
    $recentProducts = \App\Models\Product::with('category')->latest()->take(5)->get();
    $recentUsers = \App\Models\User::latest()->take(5)->get();

    $stats = [
        ['📦', 'Produits', $productsCount, '#0d6efd', route('products.index')],
        ['🗂️', 'Catégories', $categoriesCount, '#6610f2', route('categories.index')],
        ['👥', 'Utilisateurs', $usersCount, '#198754', null],
        ['🧾', 'Commandes', $ordersCount, '#fd7e14', null],
    ];
@endphp

@section('content')
{{-- En-tête --}}
<div class="p-4 p-md-5 mb-4 rounded-4 text-white shadow position-relative overflow-hidden"
     style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);">
    <div class="position-absolute rounded-circle bg-white bg-opacity-10"
         style="width: 260px; height: 260px; top: -90px; right: -60px;"></div>
    <div class="position-relative d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="badge bg-warning text-dark mb-2">Administration</span>
            <h1 class="h2 fw-bold mb-1">Bonjour, {{ auth()->user()->name }} 👋</h1>
            <p class="mb-0" style="opacity: .9;">Voici un aperçu de votre boutique.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('products.create') }}" class="btn btn-light fw-semibold">+ Nouveau produit</a>
            <a href="{{ route('categories.create') }}" class="btn btn-outline-light">+ Nouvelle catégorie</a>
        </div>
    </div>
</div>

{{-- Statistiques --}}
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
    @foreach ($stats as [$icon, $label, $value, $color, $link])
        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                        @style(['width' => '60px', 'height' => '60px', 'font-size' => '1.8rem', 'background' => $color . '1a'])>
                        {{ $icon }}
                    </div>
                    <div>
                        <div class="text-muted small">{{ $label }}</div>
                        <div class="h2 fw-bold mb-0" @style(['color' => $color])>{{ $value }}</div>
                        @if ($link)
                            <a href="{{ $link }}" class="small text-decoration-none">Voir tout →</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4 mb-4">
    {{-- Produits récents --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                <h2 class="h5 fw-bold mb-0">Produits récents</h2>
                <a href="{{ route('products.index') }}" class="btn btn-outline-primary btn-sm">Tout gérer</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produit</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentProducts as $product)
                            @php
                                $stockClass = $product->stock <= 10 ? 'bg-danger' : 'bg-success';
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $product->image_url }}" alt="" class="rounded-2"
                                             style="width: 48px; height: 36px; object-fit: cover;">
                                        <span class="fw-semibold">{{ $product->name }}</span>
                                    </div>
                                </td>
                                <td><span class="badge bg-secondary">{{ $product->category->name ?? '-' }}</span></td>
                                <td>{{ number_format($product->price, 2) }} MAD</td>
                                <td><span class="badge {{ $stockClass }}">{{ $product->stock }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('products.show', $product) }}"
                                       class="btn btn-outline-secondary btn-sm">Voir</a>
                                    <a href="{{ route('products.edit', $product) }}"
                                       class="btn btn-outline-warning btn-sm">Modifier</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">Aucun produit.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Stock faible --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3">
                <h2 class="h5 fw-bold mb-0">⚠️ Stock faible</h2>
                <div class="text-muted small">Produits avec 10 unités ou moins</div>
            </div>
            <div class="card-body pt-2">
                @forelse ($lowStock as $product)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-semibold">{{ $product->name }}</div>
                            <div class="small text-muted">{{ $product->category->name ?? '-' }}</div>
                        </div>
                        <span class="badge bg-danger fs-6">{{ $product->stock }}</span>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <div class="fs-1">✅</div>
                        Tous les stocks sont suffisants.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Derniers utilisateurs --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 pt-3">
        <h2 class="h5 fw-bold mb-0">Derniers utilisateurs</h2>
    </div>
    <div class="list-group list-group-flush">
        @foreach ($recentUsers as $user)
            @php
                $roleClass = $user->role === 'admin' ? 'bg-warning text-dark' : 'bg-light text-primary border';
                $roleLabel = $user->role === 'admin' ? 'Admin' : 'Client';
            @endphp
            <div class="list-group-item d-flex align-items-center gap-3">
                <div class="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width: 42px; height: 42px; background: linear-gradient(135deg, #0d6efd, #6610f2);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="flex-grow-1">
                    <div class="fw-semibold">{{ $user->name }}</div>
                    <div class="small text-muted">{{ $user->email }}</div>
                </div>
                <span class="badge {{ $roleClass }}">{{ $roleLabel }}</span>
            </div>
        @endforeach
    </div>
</div>
@endsection