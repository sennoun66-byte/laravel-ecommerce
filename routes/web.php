<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Models\Cart;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WebAuthController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', [TestController::class, 'index']);



Route::get('/test-total', function () {
    $cart = Cart::first();

    return response()->json([
        'items' => $cart->items()->with('product')->get()->map(fn ($item) => [
            'product'  => $item->product->name,
            'price'    => $item->product->price,
            'quantity' => $item->quantity,
            'subtotal' => $item->getSubtotal(),
        ]),
        'total' => $cart->getTotalPrice(),
    ]);
});

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

Route::resource('products', ProductController::class);

Route::get('/categories/{category}/products', [ProductController::class, 'byCategory'])
    ->name('categories.products');

Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login'])
        ->middleware('throttle:5,1');
    Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register']);
});


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

    // Panier : réservé aux utilisateurs connectés
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/items/{item}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
});

Route::get('/admin', function () {
    return view('admin.dashboard');
})->name('admin')->middleware(['auth', 'can:access-admin']);