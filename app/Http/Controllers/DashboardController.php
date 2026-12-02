<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Order,Payment,User,Service};

class DashboardController extends Controller
{
    public function admin(){
        $stats=[
            'revenue'=>(float)Order::where('payment_status','PAID')->sum('total'),
            'orders'=>(int)Order::count(),
            'new'=>(int)Order::where('project_status','Menunggu Pembayaran')->count(),
            'done'=>(int)Order::where('project_status','Selesai')->count(),
            'customers'=>(int)User::where('role','customer')->count(),
        ];
        $orders=Order::latest()->take(8)->get();
        $chart=Order::where('payment_status','PAID')->selectRaw('DATE(created_at) date, SUM(total) total')->groupBy('date')->latest('date')->take(14)->get()->reverse()->values();
        return view('admin.dashboard',compact('stats','orders','chart'));
    }
    public function customer(){
        $orders=auth()->user()->orders()->latest()->with('items')->get();
        return view('customer.dashboard',compact('orders'));
    }
}
