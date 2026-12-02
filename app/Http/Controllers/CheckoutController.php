<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Models\{Cart,Order,Payment,Invoice,ManualPaymentAccount,Coupon,CouponUsage,Service};

class CheckoutController extends Controller
{
    public function create(Request $request){
        $cart=auth()->check()?Cart::where('user_id',auth()->id())->with('items.service')->first():Cart::where('session_id',$request->session()->getId())->with('items.service')->first();
        abort_if(! $cart || $cart->items->isEmpty(),302);
        return redirect()->route('cart.index')->with('error','Keranjang masih kosong.');
    }
    public function form(Request $request){
        $directBuyServiceId = $request->session()->get('buy_now_service_id');
        if ($directBuyServiceId) {
            $service = Service::where('is_active', true)->findOrFail($directBuyServiceId);
            $items = $this->serviceItems($service);
        } else {
            $cart=auth()->check()?Cart::where('user_id',auth()->id())->with('items.service')->first():Cart::where('session_id',$request->session()->getId())->with('items.service')->first();
            abort_if(! $cart || $cart->items->isEmpty(),404);
            $items = $cart->items;
        }

        return view('checkout.index',[
            'items'=>$items,
            'cartTotal'=>$items->sum(fn($item)=>$item->price*$item->quantity),
            'accounts'=>ManualPaymentAccount::where('is_active',true)->get(),
            'midtransConfigured'=>$this->midtransConfigured(),
        ]);
    }

    public function buyNow(Request $request, Service $service)
    {
        abort_unless($service->is_active, 404);
        $request->session()->put('buy_now_service_id', $service->id);

        return redirect()->route('checkout');
    }

    public function store(Request $request){
        $data=$request->validate(['customer_name'=>'required|string|max:255','customer_email'=>'required|email','customer_phone'=>'required|string|max:20','address'=>'nullable|string','payment_method'=>'required|in:manual,midtrans','coupon'=>'nullable|string']);
        if ($data['payment_method'] === 'midtrans' && ! $this->midtransConfigured()) {
            return back()->withInput()->withErrors([
                'payment_method' => 'Pembayaran Midtrans belum dikonfigurasi. Silakan pilih Transfer Manual atau hubungi admin.',
            ]);
        }

        $directBuyServiceId = $request->session()->get('buy_now_service_id');
        $cart = null;
        if ($directBuyServiceId) {
            $service = Service::where('is_active', true)->findOrFail($directBuyServiceId);
            $items = $this->serviceItems($service);
        } else {
            $cart=auth()->check()?Cart::where('user_id',auth()->id())->with('items.service')->first():Cart::where('session_id',$request->session()->getId())->with('items.service')->first();
            abort_if(! $cart || $cart->items->isEmpty(),422,'Keranjang kosong.');
            $items = $cart->items;
        }

        $order=DB::transaction(function() use($data,$cart,$items){
            $subtotal=$items->sum(fn($item)=>$item->price*$item->quantity);
            $discount=0;
            $coupon=null;
            if(!empty($data['coupon'])){
                $coupon=Coupon::where('code',strtoupper(trim($data['coupon'])))->where('is_active',true)->first();
                if($coupon){
                    $validFrom=!$coupon->starts_at || $coupon->starts_at->lte(now());
                    $validUntil=!$coupon->expires_at || $coupon->expires_at->gte(now());
                    $underLimit=!$coupon->usage_limit || $coupon->used_count<$coupon->usage_limit;
                    if($validFrom && $validUntil && $underLimit && $subtotal>=($coupon->minimum_total??0)){
                        $discount=$coupon->type==='percentage'?round($subtotal*$coupon->value/100,2):min((float)$coupon->value,$subtotal);
                    }else{
                        $coupon=null;
                    }
                }
            }
            $total=max(0,$subtotal-$discount);
            $order=Order::create([...$data,'invoice_number'=> 'GM-'.now()->format('Ymd').'-'.str_pad((string)random_int(1,999999),6,'0',STR_PAD_LEFT),'user_id'=>auth()->id(),'guest_token'=>auth()->check()?null:bin2hex(random_bytes(32)),'subtotal'=>$subtotal,'discount'=>$discount,'total'=>$total,'payment_status'=>'UNPAID','project_status'=>'Menunggu Pembayaran']);
            foreach($items as $item){ $order->items()->create(['service_id'=>$item->service_id,'service_name'=>$item->service->name,'quantity'=>$item->quantity,'price'=>$item->price,'subtotal'=>$item->price*$item->quantity]); }
            Payment::create(['order_id'=>$order->id,'provider'=>$data['payment_method'],'amount'=>$total,'status'=>'pending']);
            Invoice::create(['order_id'=>$order->id,'number'=>$order->invoice_number]);
            if($coupon){
                CouponUsage::create(['coupon_id'=>$coupon->id,'order_id'=>$order->id,'user_id'=>auth()->id()]);
                $coupon->increment('used_count');
            }
            if ($cart) {
                $cart->items()->delete();
                $cart->delete();
            }
            return $order;
        });
        if ($directBuyServiceId) {
            $request->session()->forget('buy_now_service_id');
        }

        if ($order->guest_token) {
            return redirect()->route('guest.orders.show', [$order, $order->guest_token]);
        }

        return redirect()->route('customer.orders.show',$order);
    }

    private function midtransConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'))
            && filled(config('services.midtrans.client_key'));
    }

    private function serviceItems(Service $service): Collection
    {
        return collect([(object) [
            'service_id' => $service->id,
            'service' => $service,
            'price' => $service->price,
            'quantity' => 1,
        ]]);
    }
}
