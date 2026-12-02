<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(Request $request){
        $orders=Order::latest()->when($request->search,fn($q,$v)=>$q->where(fn($q)=>$q->where('invoice_number','like',"%$v%")->orWhere('customer_name','like',"%$v%")))->paginate(15)->withQueryString();
        return view('admin.orders.index',compact('orders'));
    }
    public function show(Order $order){ return view('admin.orders.show',['order'=>$order->load('items','payment','progress','brief','files','invoice','user')]); }
    public function update(Request $request,Order $order){
        $data=$request->validate(['payment_status'=>'nullable|in:UNPAID,WAITING_VERIFICATION,PAID,REJECTED,REFUNDED','project_status'=>'nullable|in:Menunggu Pembayaran,Menunggu Konfirmasi,Pembayaran Berhasil,Menunggu Brief,Dalam Antrian,Sedang Dikerjakan,Menunggu Revisi,Selesai,Dibatalkan','admin_note'=>'nullable|string']);
        $order->update(array_filter($data,fn($v)=>$v!==null));
        if(!empty($data['project_status'])) $order->progress()->create(['status'=>$data['project_status'],'description'=>'Status diperbarui oleh admin']);
        if(($data['payment_status']??null)==='PAID') $order->payment()->update(['status'=>'paid','paid_at'=>now()]);
        if(($data['payment_status']??null)==='REJECTED') $order->payment()->update(['status'=>'rejected']);
        if(($data['payment_status']??null)==='REFUNDED') $order->payment()->update(['status'=>'refunded']);
        return back()->with('success','Pesanan berhasil diperbarui.');
    }

    public function uploadResult(Request $request, Order $order)
    {
        $data = $request->validate([
            'result' => 'required|file|mimes:pdf,zip,rar,jpg,jpeg,png|max:20480',
            'description' => 'nullable|string|max:1000',
        ]);
        $file = $data['result'];
        $path = $file->store('project-results', 'public');
        $order->files()->create([
            'uploaded_by' => auth()->id(),
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'type' => $file->getClientMimeType(),
        ]);
        $order->update(['project_status' => 'Menunggu Revisi']);
        $order->progress()->create([
            'status' => 'Menunggu Revisi',
            'description' => $data['description'] ?: 'Hasil proyek telah diunggah dan menunggu review pelanggan.',
        ]);

        return back()->with('success', 'Hasil proyek berhasil diunggah.');
    }
}
