@extends('layouts.app')

@section('title', 'Modifier ' . $product->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9 col-lg-7">
        <div class="card border-0 shadow overflow-hidden">

            {{-- En-tête avec l'image du produit --}}
            <div class="p-4 text-white d-flex align-items-center gap-3"
                 style="background: linear-gradient(135deg, #fd7e14 0%, #dc3545 100%);">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                     class="rounded-3 border border-2 border-white"
                     style="width: 84px; height: 60px; object-fit: cover;">
                <div>
                    <h1 class="h4 fw-bold mb-0">Modifier le produit</h1>
                    <div style="opacity: .9;">{{ $product->name }}</div>
                </div>
            </div>

            {{-- Formulaire --}}
            <div class="card-body p-4">
                <form action="{{ route('products.update', $product) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-floating mb-3">
                        <input type="text" id="name" name="name"
                               value="{{ old('name', $product->name) }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Nom" required>
                        <label for="name">Nom du produit</label>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-floating mb-3">
                        <textarea id="description" name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Description" style="height: 130px">{{ old('description', $product->description) }}</textarea>
                        <label for="description">Description</label>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="form-floating">
                                    <input type="number" step="0.01" min="0" id="price" name="price"
                                           value="{{ old('price', $product->price) }}"
                                           class="form-control @error('price') is-invalid @enderror"
                                           placeholder="Prix" required>
                                    <label for="price">Prix</label>
                                </div>
                                <span class="input-group-text">MAD</span>
                                @error('price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-floating">
                                <select id="category_id" name="category_id"
                                        class="form-select @error('category_id') is-invalid @enderror" required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="category_id">Catégorie</label>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg px-4">Enregistrer</button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-lg">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection