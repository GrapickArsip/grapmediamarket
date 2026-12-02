@extends('layouts.app')
@section('title','Tracking '.$order->invoice_number)
@section('content')
@php
    $guestOrder = $order->user_id === null && $order->guest_token !== null;
    $briefUrl = $guestOrder ? route('guest.orders.brief', [$order, $order->guest_token]) : route('customer.orders.brief', $order);
    $proofUrl = $guestOrder ? route('guest.orders.payment-proof', [$order, $order->guest_token]) : route('customer.orders.payment-proof', $order);
    $midtransUrl = $guestOrder ? route('guest.midtrans.create', [$order, $order->guest_token]) : route('customer.midtrans.create', $order);
    $invoiceUrl = $guestOrder ? route('guest.invoices.download', [$order, $order->guest_token]) : route('customer.invoices.download', $order);
    $midtransConfigured = filled(config('services.midtrans.server_key')) && filled(config('services.midtrans.client_key'));
@endphp
<section class="mx-auto max-w-5xl px-5 py-10">
    <a href="{{ $guestOrder ? route('catalog.index') : route('customer.orders.index') }}" class="text-sm font-bold text-blue-600">← {{ $guestOrder ? 'Kembali ke layanan' : 'Kembali' }}</a>
    <div class="mt-5 grid gap-6 md:grid-cols-[1fr_300px]">
        <div class="rounded-2xl border bg-white p-6">
            <p class="text-sm text-slate-500">Nomor Pesanan</p>
            <h1 class="text-2xl font-extrabold text-blue-950">{{ $order->invoice_number }}</h1>
            @if($guestOrder)
                <p class="mt-3 rounded-xl bg-amber-50 p-4 text-sm text-amber-800">Simpan halaman ini atau tautannya untuk melihat status pesanan Anda kembali.</p>
            @endif
            <div class="mt-6 rounded-xl bg-blue-50 p-5"><p class="text-sm text-slate-500">Status Proyek</p><b class="text-blue-700">{{ $order->project_status }}</b></div>
            <h2 class="mt-8 font-bold">Riwayat Progress</h2>
            <div class="mt-4 space-y-3">@forelse($order->progress as $progress)<div class="border-l-2 border-blue-500 pl-4"><b>{{ $progress->status }}</b><p class="text-sm text-slate-500">{{ $progress->description }}</p></div>@empty<p class="text-sm text-slate-500">Belum ada progress.</p>@endforelse</div>
            <form method="POST" action="{{ $briefUrl }}" enctype="multipart/form-data" class="mt-8 border-t pt-6">
                @csrf
                <h2 class="font-bold">Kirim Brief</h2>
                <textarea name="brief" required rows="5" class="mt-3 w-full rounded-xl border-slate-300" placeholder="Uraikan kebutuhan proyek...">{{ old('brief', $order->brief?->brief) }}</textarea>
                <input name="files[]" type="file" multiple class="mt-3 block w-full text-sm">
                <button class="mt-4 rounded-xl bg-blue-600 px-5 py-3 font-bold text-white">Kirim Brief</button>
            </form>
        </div>
        <aside class="h-fit rounded-2xl border bg-white p-6">
            <p class="font-bold">Informasi Pembayaran</p>
            <div class="mt-4 space-y-3 text-sm"><div class="flex justify-between"><span>Status</span><b>{{ $order->payment_status }}</b></div><div class="flex justify-between"><span>Total</span><b>Rp{{ number_format($order->total,0,',','.') }}</b></div></div>
            @if($order->payment_method==='manual' && $order->payment_status==='UNPAID')
                <form method="POST" action="{{ $proofUrl }}" enctype="multipart/form-data" class="mt-6 border-t pt-5">
                    @csrf
                    <label class="block text-sm font-bold">Bukti Transfer<input name="proof" type="file" required accept=".jpg,.jpeg,.png,.pdf" class="mt-2 block w-full text-sm"></label>
                    <textarea name="note" rows="3" class="mt-3 w-full rounded-xl border-slate-300" placeholder="Catatan pembayaran"></textarea>
                    <button class="mt-3 w-full rounded-xl bg-emerald-600 py-3 font-bold text-white">Kirim Bukti Transfer</button>
                </form>
            @endif
            @if($order->payment_method==='midtrans' && $order->payment_status!=='PAID')
                @if($midtransConfigured)
                    <button id="pay-midtrans" class="mt-6 w-full rounded-xl bg-blue-600 py-3 font-bold text-white">Bayar via Midtrans</button>
                @else
                    <p class="mt-6 rounded-xl bg-amber-50 p-4 text-sm text-amber-800">Midtrans belum dikonfigurasi. Silakan hubungi admin untuk menyelesaikan pembayaran.</p>
                @endif
            @endif
            <a href="{{ $invoiceUrl }}" class="mt-4 block rounded-xl border py-3 text-center font-bold">Unduh Invoice PDF</a>
        </aside>
    </div>
</section>
@if($order->payment_method==='midtrans' && $midtransConfigured)
<script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
    document.getElementById('pay-midtrans')?.addEventListener('click', async () => {
        try {
            const response = await fetch('{{ $midtransUrl }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            });
            const data = await response.json();

            if (!response.ok || !data.token) {
                throw new Error(data.message || 'Gagal membuat pembayaran Midtrans.');
            }
            if (!window.snap) {
                throw new Error('Midtrans Snap gagal dimuat. Periksa koneksi internet lalu coba lagi.');
            }

            window.snap.pay(data.token, {
                onSuccess: () => location.reload(),
                onPending: () => location.reload(),
                onError: () => alert('Pembayaran gagal. Silakan coba lagi.'),
            });
        } catch (error) {
            alert(error.message || 'Tidak dapat menghubungi Midtrans saat ini.');
        }
    });
</script>
@endif
@endsection
