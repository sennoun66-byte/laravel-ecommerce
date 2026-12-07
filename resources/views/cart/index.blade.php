@extends('layouts.app')

@section('title', 'Mon panier')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">🛒 Mon panier</h1>
    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">← Continuer mes achats</a>
</div>

@if ($items->isEmpty())
    {{-- Panier vide --}}
    <div class="card border-0 shadow-sm text-center">
        <div class="card-body py-5">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3 text-white"
                 style="width: 110px; height: 110px; font-size: 3.2rem;
                        background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);">🛒</div>
            <h2 class="h4 fw-bold">Votre panier est vide</h2>
            <p class="text-muted mb-4">Ajoutez des produits pour les retrouver ici.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg px-4">Découvrir les produits</a>
        </div>
    </div>
@else
    <div class="row g-4">
        {{-- Articles --}}
        <div class="col-lg-8">
            @foreach ($items as $item)
                <div class="card border-0 shadow-sm mb-3 overflow-hidden">
                    <div class="row g-0 align-items-center">
                        <div class="col-4 col-md-3">
                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}"
                                 class="w-100" style="height: 130px; object-fit: cover;">
                        </div>

                        <div class="col-8 col-md-9">
                            <div class="card-body">
                                <div class="d-flex justify-content-between flex-wrap gap-2">
                                    <div>
                                        <h5 class="card-title mb-1">{{ $item->product->name }}</h5>
                                        <div class="text-muted small">
                                            {{ number_format($item->product->price, 2) }} MAD / unité
                                        </div>
                                    </div>
                                    <div class="fs-5 fw-bold text-primary">
                                        {{ number_format($item->product->price * $item->quantity, 2) }} MAD
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                                    <form method="POST" action="{{ route('cart.update', $item->id) }}"
                                          class="d-flex align-items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label class="small text-muted mb-0" for="qty-{{ $item->id }}">Qté</label>
                                        <input type="number" id="qty-{{ $item->id }}" name="quantity"
                                               value="{{ $item->quantity }}" min="1"
                                               class="form-control form-control-sm" style="width: 80px">
                                        <button type="submit" class="btn btn-outline-secondary btn-sm">Mettre à jour</button>
                                    </form>

                                    <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">🗑️ Retirer</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Résumé --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm position-sticky" style="top: 1rem;">
                <div class="p-3 text-white rounded-top"
                     style="background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);">
                    <h2 class="h5 fw-bold mb-0">Résumé de la commande</h2>
                </div>

                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Articles</span>
                        <span class="fw-semibold">{{ $items->sum('quantity') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Produits différents</span>
                        <span class="fw-semibold">{{ $items->count() }}</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fs-5">Total</span>
                        <span class="fs-3 fw-bold text-primary">
                            {{ number_format($cart->getTotalPrice(), 2) }} MAD
                        </span>
                    </div>

                    <form method="POST" action="{{ route('cart.clear') }}"
                          onsubmit="return confirm('Vider le panier ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">Vider le panier</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection