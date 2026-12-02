@extends('layouts.app')
@section('title','Checkout')
@section('content')
<section class="mx-auto max-w-5xl px-5 py-14">
    <h1 class="text-3xl font-extrabold text-blue-950">Checkout Pemesanan</h1>
    <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 grid gap-8 md:grid-cols-[1fr_320px]">
        @csrf
        <div class="space-y-5 rounded-2xl border bg-white p-6">
            <h2 class="font-bold">Data pelanggan</h2>
            <label class="block text-sm font-bold">Nama Lengkap<input name="customer_name" value="{{ old('customer_name',auth()->user()->name ?? '') }}" required class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3"></label>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-bold">Email<input name="customer_email" type="email" value="{{ old('customer_email',auth()->user()->email ?? '') }}" required class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3"></label>
                <label class="block text-sm font-bold">WhatsApp<input name="customer_phone" value="{{ old('customer_phone',auth()->user()->phone ?? '') }}" required class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3"></label>
            </div>
            <label class="block text-sm font-bold">Alamat / Catatan proyek<textarea name="address" rows="3" class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3"></textarea></label>
            <fieldset>
                <legend class="text-sm font-bold">Metode pembayaran</legend>
                <label class="mt-3 flex items-center gap-3 rounded-xl border p-4">
                    <input type="radio" name="payment_method" value="manual" checked>
                    <span><b>Transfer Manual</b><small class="block text-slate-500">@foreach($accounts as $account){{ $account->bank_name }} • {{ $account->account_number }} ({{ $account->account_name }})@endforeach</small></span>
                </label>
                <label class="mt-3 flex items-center gap-3 rounded-xl border p-4 {{ $midtransConfigured ? '' : 'opacity-60' }}">
                    <input type="radio" name="payment_method" value="midtrans" {{ $midtransConfigured ? '' : 'disabled' }}>
                    <span>
                        <b>Midtrans Snap</b>
                        <small class="block text-slate-500">
                            {{ $midtransConfigured ? 'QRIS, Virtual Account, E-Wallet' : 'Belum dikonfigurasi. Admin perlu mengisi API key Midtrans.' }}
                        </small>
                    </span>
                </label>
                @error('payment_method')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </fieldset>
        </div>
        <aside class="h-fit rounded-2xl border bg-white p-6">
            <p class="font-bold">Ringkasan Pesanan</p>
            <label class="mt-4 block text-sm font-bold">Kode Kupon<input name="coupon" value="{{ old('coupon') }}" class="mt-2 w-full rounded-xl border-slate-300 px-4 py-3" placeholder="Opsional"></label>
            @foreach($items as $item)
                <div class="mt-4 flex justify-between text-sm"><span>{{ $item->quantity }}× {{ $item->service->name }}</span><b>Rp{{ number_format($item->price*$item->quantity,0,',','.') }}</b></div>
            @endforeach
            <div class="mt-5 flex justify-between border-t pt-5"><span>Total</span><b>Rp{{ number_format($cartTotal,0,',','.') }}</b></div>
            <button class="mt-6 w-full rounded-xl bg-blue-600 py-3.5 font-bold text-white">Buat Pesanan</button>
        </aside>
    </form>
</section>
@endsection
