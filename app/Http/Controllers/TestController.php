<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;

class TestController extends Controller
{
    public function index()
    {
        $product = Product::first();
        $category = Category::first();
        $user = User::first();
        $cart = Cart::first();

        return response()->json([
       
            'all_products' => Product::all(),

            
            'product_by_id' => Product::find(1),

           
            'category_of_product' => $product->category,

            
            'products_of_category' => $category->products,

            
            'cart_of_user' => $user->cart,

          
            'items_of_cart' => $cart->items,

           
            'orders_of_user' => $user->orders,
        ]);
    }
}
