@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}"
                 style="height: 320px; object-fit: cover;">

            <div class="card-body p-4">
                <span class="badge bg-secondary mb-2">{{ $product->category->name ?? 'Aucune' }}</span>
                <h1 class="h3">{{ $product->name }}</h1>

                <p class="text-muted">{{ $product->description ?? 'Aucune description' }}</p>

                <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-3">
                    <span class="fs-4 fw-bold text-primary">{{ number_format($product->price, 2) }} DH</span>
                    <span>Stock : <strong>{{ $product->stock }}</strong></span>
                </div>

                <form method="POST" action="{{ route('cart.add') }}" class="d-flex gap-2">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="number" name="quantity" value="1" min="1"
                           class="form-control" style="max-width: 100px">
                    <button type="submit" class="btn btn-primary flex-grow-1">Ajouter au panier</button>
                </form>
            </div>

            <div class="card-footer bg-white d-flex gap-2 p-3">
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">← Retour à la liste</a>

                @can('update', $product)
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-warning">Modifier</a>
                @endcan

                @can('delete', $product)
                    <form action="{{ route('products.destroy', $product) }}" method="POST"
                          onsubmit="return confirm('Supprimer ce produit ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">Supprimer</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</div>
@endsection