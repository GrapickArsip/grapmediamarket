<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use App\Models\Order;

class MidtransController extends Controller
{
    public function create(Order $order){
        abort_unless(auth()->check() && $order->user_id===auth()->id(),403);
        return $this->createSnapToken($order);
    }

    public function createGuest(Order $order, string $token)
    {
        abort_unless(
            $order->user_id === null && $order->guest_token !== null && hash_equals($order->guest_token, $token),
            404
        );

        return $this->createSnapToken($order);
    }

    private function createSnapToken(Order $order)
    {
        abort_unless(
            filled(config('services.midtrans.server_key')) && filled(config('services.midtrans.client_key')),
            503,
            'Pembayaran Midtrans belum dikonfigurasi. Silakan hubungi admin.'
        );

        Config::$serverKey=config('services.midtrans.server_key'); Config::$isProduction=config('services.midtrans.is_production',false); Config::$isSanitized=true; Config::$is3ds=true;
        $params=['transaction_details'=>['order_id'=>$order->invoice_number,'gross_amount'=>$order->total],'customer_details'=>['first_name'=>$order->customer_name,'email'=>$order->customer_email,'phone'=>$order->customer_phone],'item_details'=>$order->items->map(fn($i)=>['id'=>$i->service_id,'price'=>$i->price,'quantity'=>$i->quantity,'name'=>substr($i->service_name,0,50)])->values()->all()];
        $token=Snap::getSnapToken($params); $order->payment()->update(['snap_token'=>$token]); return response()->json(['token'=>$token]);
    }
    public function notification(Request $request){
        if (! filled(config('services.midtrans.server_key'))) {
            return response()->json(['message' => 'Midtrans is not configured.'], 503);
        }

        $payload=$request->all(); $signature=hash('sha512',($payload['order_id']??'').($payload['status_code']??'').($payload['gross_amount']??'').config('services.midtrans.server_key'));
        $valid=hash_equals($signature,$payload['signature_key']??'');
        $order=Order::where('invoice_number',$payload['order_id']??'')->first();
        if($order){ $order->notifications()->create(['transaction_id'=>$payload['transaction_id']??null,'signature'=>$payload['signature_key']??null,'payload'=>$payload,'is_valid'=>$valid]); }
        if(! $valid) return response()->json(['status'=>'invalid-signature'],403);
        $paid=in_array($payload['transaction_status']??'',['capture','settlement']);
        $pending=in_array($payload['transaction_status']??'',['pending','challenge']);
        if($paid){ $order?->update(['payment_status'=>'PAID','project_status'=>'Pembayaran Berhasil']); $order?->payment()->update(['status'=>'paid','provider_transaction_id'=>$payload['transaction_id']??null,'paid_at'=>now()]); }
        elseif($pending){ $order?->update(['payment_status'=>'WAITING_VERIFICATION','project_status'=>'Menunggu Konfirmasi']); $order?->payment()->update(['status'=>'pending']); }
        elseif(in_array($payload['transaction_status']??'',['deny','expire','cancel'])){ $order?->update(['payment_status'=>'REJECTED','project_status'=>'Dibatalkan']); $order?->payment()->update(['status'=>'failed']); }
        return response()->json(['status'=>'ok']);
    }
}
