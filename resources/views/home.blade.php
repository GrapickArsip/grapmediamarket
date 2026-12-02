@extends('layouts.app')
@section('title','Solusi Digital Profesional')
@section('content')
<section class="relative overflow-hidden">
    <div class="absolute -left-32 top-20 h-80 w-80 rounded-full bg-blue-200/40 blur-3xl"></div>
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-20 md:grid-cols-[1.1fr_.9fr] md:py-28">
        <div>
            <span class="rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-bold text-blue-700">Creative & Technology Partner</span>
            <h1 class="mt-7 max-w-3xl text-5xl font-extrabold leading-[1.08] text-blue-950 md:text-6xl">Wujudkan Ide Jadi <span class="text-blue-600">Karya Profesional.</span></h1>
            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">GRAPMEDIA menghadirkan layanan website, teknologi, arsitektur, interior, dan branding dalam satu partner yang terpercaya.</p>
            <div class="mt-8 flex flex-wrap gap-3"><a href="{{ route('catalog.index') }}" class="rounded-xl bg-blue-600 px-6 py-3.5 font-bold text-white shadow-lg shadow-blue-200">Lihat Layanan</a><a href="https://wa.me/6281992699963" class="rounded-xl border border-slate-300 bg-white px-6 py-3.5 font-bold text-slate-800">Konsultasi Gratis</a></div>
            <div class="mt-10 grid grid-cols-3 gap-5 border-t pt-6"><div><b class="text-2xl text-blue-950">150+</b><p class="text-sm text-slate-500">Proyek</p></div><div><b class="text-2xl text-blue-950">98%</b><p class="text-sm text-slate-500">Puasan Klien</p></div><div><b class="text-2xl text-blue-950">5+</b><p class="text-sm text-slate-500">Tahun</p></div></div>
        </div>
        <div class="relative">
            <div class="aspect-[4/3] rounded-[2rem] bg-gradient-to-br from-blue-950 via-blue-800 to-cyan-400 p-8 shadow-2xl">
                <div class="h-full rounded-2xl border border-white/20 bg-white/10 p-6 backdrop-blur">
                    <div class="flex gap-2"><span class="h-3 w-3 rounded-full bg-red-400"></span><span class="h-3 w-3 rounded-full bg-yellow-300"></span><span class="h-3 w-3 rounded-full bg-green-400"></span></div>
                    <div class="mt-10 grid grid-cols-2 gap-4"><div class="h-32 rounded-xl bg-white/90 p-5"><div class="h-3 w-16 rounded bg-blue-200"></div><div class="mt-5 h-10 w-full rounded bg-blue-100"></div></div><div class="h-32 rounded-xl bg-blue-400/40"></div></div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-16" id="layanan">
    <div class="flex items-end justify-between"><div><p class="text-sm font-bold uppercase tracking-widest text-blue-600">Katalog Layanan</p><h2 class="mt-2 text-3xl font-extrabold text-blue-950">Solusi sesuai kebutuhan Anda</h2></div><a href="{{ route('catalog.index') }}" class="hidden text-sm font-bold text-blue-600 md:block">Lihat semua →</a></div>
    <div class="mt-8 grid gap-5 md:grid-cols-3">
        @foreach($services as $service)
        <article class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
            <div class="flex aspect-[16/10] items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-slate-100 to-blue-100">
                @if($service->thumbnail)
                    <img src="{{ str_starts_with($service->thumbnail, 'images/') ? asset($service->thumbnail) : asset('storage/'.$service->thumbnail) }}" alt="{{ $service->name }}" loading="lazy" class="h-full w-full object-cover">
                @else
                    <i data-lucide="{{ $service->category->icon ?? 'sparkles' }}" class="h-12 w-12 text-blue-600"></i>
                @endif
            </div>
            <p class="mt-5 text-xs font-bold text-blue-600">{{ $service->category->name ?? 'Layanan' }}</p><h3 class="mt-2 text-xl font-bold text-blue-950">{{ $service->name }}</h3><p class="mt-3 min-h-12 text-sm leading-6 text-slate-500">{{ $service->short_description }}</p>
            <div class="mt-5 flex items-center justify-between border-t pt-4"><div><span class="text-xs text-slate-400">Mulai</span><p class="font-extrabold text-blue-950">Rp{{ number_format($service->price,0,',','.') }}</p></div><form action="{{ route('checkout.buy-now',$service) }}" method="POST">@csrf<button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-bold text-white">Beli</button></form></div>
        </article>
        @endforeach
    </div>
</section>
<section class="bg-blue-950 py-16 text-white" id="tentang"><div class="mx-auto grid max-w-7xl gap-10 px-5 md:grid-cols-4">@foreach(['Desain Premium','Responsif','Pengerjaan Transparan','Garansi Revisi'] as $item)<div class="rounded-2xl border border-white/10 p-6"><i data-lucide="badge-check" class="h-8 w-8 text-blue-400"></i><h3 class="mt-5 font-bold">{{ $item }}</h3><p class="mt-2 text-sm leading-6 text-slate-300">Standar kualitas profesional untuk hasil yang maksimal.</p></div>@endforeach</div></section>
<section class="mx-auto max-w-7xl px-5 py-16" id="portfolio">
    <p class="text-sm font-bold uppercase tracking-widest text-blue-600">Portfolio</p>
    <h2 class="mt-2 text-3xl font-extrabold text-blue-950">Karya terbaru kami</h2>
    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($portfolios as $portfolio)
        <article class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-xl">
            <div class="flex aspect-[4/3] items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-blue-950 via-blue-800 to-cyan-500 text-white">
                @if($portfolio->image)
                    <img src="{{ str_starts_with($portfolio->image, 'images/') ? asset($portfolio->image) : asset('storage/'.$portfolio->image) }}" alt="{{ $portfolio->title }}" loading="lazy" class="h-full w-full object-cover">
                @else
                    <div class="flex flex-col items-center gap-3">
                        <i data-lucide="folder-git-2" class="h-12 w-12"></i>
                        <span class="text-xs font-bold uppercase tracking-widest text-blue-100">Repository GitHub</span>
                    </div>
                @endif
            </div>
            <h3 class="mt-4 text-lg font-bold text-blue-950">{{ $portfolio->title }}</h3>
            <p class="mt-2 min-h-24 text-sm leading-6 text-slate-500">{{ $portfolio->description }}</p>
            @if($portfolio->url)
                <a href="{{ $portfolio->url }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-blue-600 hover:text-blue-800">
                    Lihat repositori <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                </a>
            @endif
        </article>
        @endforeach
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-16"><h2 class="text-center text-3xl font-extrabold text-blue-950">Dipercaya klien profesional</h2><div class="mt-8 grid gap-5 md:grid-cols-2">@foreach($testimonials as $testimonial)<blockquote class="rounded-2xl border bg-white p-6"><div class="text-amber-400">★★★★★</div><p class="mt-4 text-slate-600">“{{ $testimonial->content }}”</p><footer class="mt-5 font-bold text-blue-950">{{ $testimonial->customer_name }}<span class="block text-xs font-normal text-slate-400">{{ $testimonial->position }}</span></footer></blockquote>@endforeach</div></section>
<section class="mx-auto max-w-3xl px-5 py-16" id="faq"><h2 class="text-center text-3xl font-extrabold text-blue-950">Pertanyaan Umum</h2><div class="mt-8 space-y-3">@foreach([['Bagaimana cara memesan?','Pilih layanan, tekan tombol Beli, lalu selesaikan checkout. Anda juga dapat mengumpulkan beberapa layanan di keranjang.'],['Berapa lama pengerjaan?','Durasi berbeda sesuai layanan dan tercantum pada detail katalog.'],['Metode pembayaran apa saja?','Transfer manual dan Midtrans Snap tersedia.']] as $faq)<details class="rounded-xl border bg-white p-5"><summary class="cursor-pointer font-bold">{{ $faq[0] }}</summary><p class="mt-3 text-sm leading-6 text-slate-600">{{ $faq[1] }}</p></details>@endforeach</div></section>
@endsection
