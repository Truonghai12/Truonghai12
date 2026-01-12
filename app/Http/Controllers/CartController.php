<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index(){
        $cart = Cart::where('users_id', Auth::user()->id);

        $totalQuantity = $cart->sum('quantity');
        $carts = $cart->orderBy('created_at','ASC')->get();
        // dd($carts);
        $products = $cart->get();

        $totalPrice = 0;
        foreach ($products as $product) {
            $totalPrice += $product->price * $product->quantity;
        }

        return view('Home.cart',compact('carts','totalQuantity','products','totalPrice'));
    }

    public function add(Product $product, Request $request){
        $quantity = $request->quantity ? floor($request->quantity) : 1;

        $cart = Cart::where('users_id', Auth::user()->id)
                    ->where('product_id', $product->id)
                    ->first(); 
    
        if ($cart) {
            Cart::where('users_id', Auth::user()->id)
                ->where('product_id', $product->id)
                ->increment('quantity', $quantity);
        } else {
            $cart = Cart::create([
                'users_id' => Auth::user()->id,
                'product_id' => $product->id,
                'price' => $product->sale_price ? $product->sale_price : $product->price,
                'quantity' => $quantity
            ]);
        }
        $favorite = Favorite::where('product_id', $product->id)->delete();
        
        return redirect()->back()->with('add-to-cart-success','success');
    }

    public function update(Product $product, Request $request){
        $quantity = $request->quantity ? floor($request->quantity) : 1;

        $cart = Cart::where('users_id', Auth::user()->id)
                    ->where('product_id', $product->id)
                    ->first();
    
        if ($cart) {
            $quantity = $request->quantity ? floor($request->quantity) : 1;
            $cart->quantity = $quantity;
            $cart->save();
        } else {
            $cart = Cart::create([
                'users_id' => Auth::user()->id,
                'product_id' => $product->id,
                'price' => $product->sale_price ? $product->sale_price : $product->price,
                'quantity' => $quantity
            ]);
        }

        return redirect(route('cart.index'))->with('add-to-cart-success','success');
    }

    public function delete($product_id){
        Cart::where('users_id', Auth::user()->id)
            ->where('product_id', $product_id)
            ->delete();
        return redirect(route('cart.index'))->with('delete-success','success');
    }
    public function deleteAll(){
        Cart::where('users_id', Auth::user()->id)
            ->delete();
        return redirect(route('cart.index'))->with('delete-success','success');
    }

    
}
