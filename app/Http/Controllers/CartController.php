<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = session()->get('cart', []);
        $subtotal = 0;
        
        foreach($cartItems as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        $deliveryFee = $subtotal > 30 ? 0 : 5.99;
        $total = $subtotal + $deliveryFee;
        
        return view('cart', compact('cartItems', 'subtotal', 'deliveryFee', 'total'));
    }

    public function add(Product $product)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                "name" => $product->name,
                "price" => $product->price,
                "quantity" => 1,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produit ajouté au panier');
    }

    public function update(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10'
        ]);

        $cart = session()->get('cart', []);

        if(isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
            
            return redirect()->route('cart.index')
                ->with('success', 'Quantité mise à jour');
        }

        return redirect()->route('cart.index')
            ->with('error', 'Produit non trouvé dans le panier');
    }

    public function remove($productId)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Produit retiré du panier');
    }
}