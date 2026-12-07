@extends('layouts.app')

@section('title', 'Catégorie : ' . $category->name)

@section('content')
{{-- Bannière catégorie --}}
<div class="position-relative rounded-4 overflow-hidden shadow mb-4">
    <img src="{{ $category->image_url }}" alt="{{ $category->name }}"
         class="w-100" style="height: 190px; object-fit: cover;">
    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-end p-4 text-white"
         style="background: linear-gradient(to top, rgba(0,0,0,.65), rgba(0,0,0,.05));">
        <h1 class="h2 fw-bold mb-1">{{ $category->name }}</h1>
        @if ($category->description)
            <p class="mb-0" style="opacity: .9;">{{ $category->description }}</p>
        @endif
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <span class="text-muted">{{ $products->count() }} produit(s)</span>
    <a href="{{ route('categories.index') }}" class="btn btn-outline-primary">← Retour aux catégories</a>
</div>

@if ($products->isEmpty())
    <div class="alert alert-info">Aucun produit dans cette catégorie.</div>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
        @foreach ($products as $product)
            <div class="col">
                <div class="card h-100 shadow-sm border-0 overflow-hidden">
                    <a href="{{ route('products.show', $product) }}">
                        <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}"
                             style="height: 200px; object-fit: cover;">
                    </a>

                    <div class="card-body">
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
@endif
@endsection