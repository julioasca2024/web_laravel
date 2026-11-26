<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $id => $qty) {
            $product = Product::find($id);
            if ($product) {
                $items[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'subtotal' => $product->price * $qty
                ];
                $total += $product->price * $qty;
            }
        }

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request)
    {
        $id = $request->input('product_id');
        $qty = max(1, (int) $request->input('qty', 1));
        $cart = session('cart', []);
        $cart[$id] = ($cart[$id] ?? 0) + $qty;
        session(['cart' => $cart]);

        return redirect()->route('cart')->with('success', 'Producto agregado');
    }

    public function remove(Request $request)
    {
        $id = $request->input('product_id');
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);

        return redirect()->route('cart');
    }
}
