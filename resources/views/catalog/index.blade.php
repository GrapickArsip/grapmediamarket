@extends('layouts.app')
@section('title','Katalog Layanan')
@section('content')
<section class="mx-auto max-w-7xl px-5 py-14">
    <div class="rounded-3xl bg-blue-950 px-7 py-12 text-white"><p class="text-sm font-bold text-blue-300">GRAPMEDIA CATALOG</p><h1 class="mt-3 text-4xl font-extrabold">Pilih layanan profesional</h1></div>
    <form class="mt-8 flex flex-wrap gap-3" method="GET">
        <input name="search" value="{{ request('search') }}" placeholder="Cari layanan..." class="min-w-64 flex-1 rounded-xl border-slate-300 px-4 py-3">
        <select name="category" class="rounded-xl border-slate-300 px-4 py-3"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->slug }}" @selected(request('category')==$category->slug)>{{ $category->name }}</option>@endforeach</select>
        <button class="rounded-xl bg-blue-600 px-6 py-3 font-bold text-white">Cari</button>
    </form>
    <div class="mt-8 grid gap-6 md:grid-cols-3">
        @foreach($services as $service)
            <article class="rounded-2xl border border-slate-200 bg-white p-5">
                <a href="{{ route('catalog.show',$service) }}" class="block">
                    <div class="flex aspect-[16/10] items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-slate-100 to-blue-100">
                        @if($service->thumbnail)
                            <img src="{{ str_starts_with($service->thumbnail, 'images/') ? asset($service->thumbnail) : asset('storage/'.$service->thumbnail) }}" alt="{{ $service->name }}" loading="lazy" class="h-full w-full object-cover">
                        @else
                            <i data-lucide="{{ $service->category->icon ?? 'sparkles' }}" class="h-12 w-12 text-blue-600"></i>
                        @endif
                    </div>
                    <p class="mt-5 text-xs font-bold text-blue-600">{{ $service->category->name ?? 'Layanan' }}</p>
                    <h2 class="mt-2 text-xl font-bold text-blue-950">{{ $service->name }}</h2>
                </a>
                <p class="mt-3 text-sm text-slate-500">{{ $service->short_description }}</p>
                <div class="mt-5 flex items-center justify-between border-t pt-4">
                    <b class="text-blue-950">Rp{{ number_format($service->price,0,',','.') }}</b>
                    <form action="{{ route('checkout.buy-now',$service) }}" method="POST">
                        @csrf
                        <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-bold text-white">Beli</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-8">{{ $services->links() }}</div>
</section>
@endsection
