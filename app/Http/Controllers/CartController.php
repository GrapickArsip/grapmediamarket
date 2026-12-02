<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Cart,CartItem,Service};

class CartController extends Controller
{
    private function cart(Request $request): Cart{
        $query=auth()->check()?Cart::firstOrCreate(['user_id'=>auth()->id()]):Cart::firstOrCreate(['session_id'=>$request->session()->getId()]);
        return $query;
    }
    public function index(Request $request){ $cart=$this->cart($request)->load('items.service'); return view('cart.index',['cart'=>$cart]); }
    public function store(Request $request, Service $service){
        abort_unless($service->is_active, 404);
        $cart=$this->cart($request);
        $item=$cart->items()->where('service_id',$service->id)->first();
        if($item){ $item->increment('quantity'); }else{ $cart->items()->create(['service_id'=>$service->id,'quantity'=>1,'price'=>$service->price]); }
        return back()->with('success','Layanan ditambahkan ke keranjang.');
    }
    public function update(Request $request, CartItem $item){
        abort_unless($this->ownsCart($request, $item),403);
        $data=$request->validate(['quantity'=>'required|integer|min:1|max:99']); $item->update($data);
        return back()->with('success','Keranjang diperbarui.');
    }
    public function destroy(Request $request, CartItem $item){
        abort_unless($this->ownsCart($request, $item),403);
        $item->delete();
        return back()->with('success','Layanan dihapus.');
    }

    private function ownsCart(Request $request, CartItem $item): bool
    {
        return auth()->check()
            ? $item->cart->user_id === auth()->id()
            : $item->cart->session_id === $request->session()->getId();
    }
}
