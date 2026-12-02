@extends('layouts.app')
@section('title','Pesanan Saya')
@section('content')
<section class="mx-auto max-w-5xl px-5 py-10"><h1 class="text-3xl font-extrabold text-blue-950">Riwayat Pesanan</h1><div class="mt-6 space-y-4">@foreach($orders as $order)<article class="rounded-2xl border bg-white p-5"><div class="flex justify-between"><div><b>{{ $order->invoice_number }}</b><p class="mt-1 text-sm text-slate-500">{{ $order->project_status }}</p></div><a class="font-bold text-blue-600" href="{{ route('customer.orders.show',$order) }}">Lihat Detail</a></div></article>@endforeach</div><div class="mt-6">{{ $orders->links() }}</div></section>
@endsection
