@extends('layouts.app')
@section('title',$service->name)
@section('content')
<section class="mx-auto grid max-w-7xl gap-10 px-5 py-14 md:grid-cols-[1.2fr_.8fr]">
    <div>
        <a href="{{ route('catalog.index') }}" class="text-sm font-bold text-blue-600">← Semua layanan</a>
        <div class="mt-6 flex aspect-[16/8] items-center justify-center overflow-hidden rounded-3xl bg-gradient-to-br from-blue-950 to-cyan-400">
            @if($service->thumbnail)
                <img src="{{ str_starts_with($service->thumbnail, 'images/') ? asset($service->thumbnail) : asset('storage/'.$service->thumbnail) }}" alt="{{ $service->name }}" class="h-full w-full object-cover">
            @else
                <i data-lucide="{{ $service->category->icon ?? 'sparkles' }}" class="h-20 w-20 text-white"></i>
            @endif
        </div>
        <h1 class="mt-8 text-4xl font-extrabold text-blue-950">{{ $service->name }}</h1>
        <p class="mt-5 leading-8 text-slate-600">{{ $service->description ?: $service->short_description }}</p>
        <h2 class="mt-8 text-xl font-bold">Fitur layanan</h2>
        <ul class="mt-4 grid gap-3 md:grid-cols-2">@foreach($service->features ?? [] as $feature)<li class="flex items-center gap-2 rounded-xl border bg-white p-3 text-sm"><i data-lucide="check" class="h-4 w-4 text-emerald-500"></i>{{ $feature }}</li>@endforeach</ul>
    </div>
    <aside class="h-fit rounded-2xl border bg-white p-6 shadow-xl"><p class="text-sm text-slate-500">Mulai dari</p><p class="mt-1 text-3xl font-extrabold text-blue-950">Rp{{ number_format($service->price,0,',','.') }}</p><dl class="mt-6 space-y-4 border-y py-5 text-sm"><div class="flex justify-between"><dt class="text-slate-500">Estimasi</dt><dd class="font-bold">{{ $service->duration }}</dd></div><div class="flex justify-between"><dt class="text-slate-500">Revisi</dt><dd class="font-bold">{{ $service->revision_count }}x</dd></div></dl><form action="{{ route('checkout.buy-now',$service) }}" method="POST" class="mt-6">@csrf<button class="w-full rounded-xl bg-blue-600 py-3.5 font-bold text-white">Beli Sekarang</button></form><a href="https://wa.me/6281992699963" class="mt-3 block rounded-xl border py-3.5 text-center font-bold">Konsultasi via WhatsApp</a></aside>
</section>
@endsection
