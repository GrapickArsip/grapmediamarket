<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description','GRAPMEDIA menyediakan jasa website, arsitektur, interior, dan branding profesional.')">
    <title>@yield('title','GRAPMEDIA') - Jasa Digital Profesional</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-slate-50 text-slate-900">
    <nav class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4">
            <a href="/" class="text-xl font-extrabold tracking-tight text-blue-950">GRAP<span class="text-blue-600">MEDIA</span></a>
            <div class="hidden items-center gap-7 text-sm font-semibold md:flex">
                <a href="/" class="hover:text-blue-600">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="hover:text-blue-600">Layanan</a>
                <a href="/#portfolio" class="hover:text-blue-600">Portfolio</a>
                <a href="/#tentang" class="hover:text-blue-600">Tentang</a>
                <a href="/#faq" class="hover:text-blue-600">FAQ</a>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('cart.index') }}" class="rounded-xl p-2 text-slate-700 hover:bg-slate-100" aria-label="Keranjang"><i data-lucide="shopping-bag" class="h-5 w-5"></i></a>
                @auth
                    <a href="{{ auth()->user()->role==='admin'?route('admin.dashboard'):route('customer.dashboard') }}" class="rounded-xl bg-blue-950 px-4 py-2 text-sm font-bold text-white">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-xl bg-blue-950 px-4 py-2 text-sm font-bold text-white">Masuk</a>
                @endauth
            </div>
        </div>
    </nav>
    @if(session('success'))<div class="mx-auto mt-4 max-w-7xl rounded-xl bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="mx-auto mt-4 max-w-7xl rounded-xl bg-red-50 px-5 py-3 text-sm font-semibold text-red-700">{{ session('error') }}</div>@endif
    <main>@yield('content')</main>
    <footer class="mt-20 border-t border-slate-200 bg-blue-950 text-white">
        <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 md:grid-cols-4">
            <div><div class="text-xl font-extrabold">GRAP<span class="text-blue-400">MEDIA</span></div><p class="mt-4 text-sm leading-7 text-slate-300">Partner digital profesional untuk website, desain, arsitektur, dan branding.</p></div>
            <div><h3 class="font-bold">Layanan</h3><div class="mt-4 space-y-2 text-sm text-slate-300"><a class="block" href="{{ route('catalog.index') }}">Website</a><a class="block" href="{{ route('catalog.index') }}">Arsitektur</a><a class="block" href="{{ route('catalog.index') }}">Interior</a></div></div>
            <div><h3 class="font-bold">Perusahaan</h3><div class="mt-4 space-y-2 text-sm text-slate-300"><a class="block" href="#tentang">Tentang</a><a class="block" href="#portfolio">Portfolio</a></div></div>
            <div><h3 class="font-bold">Hubungi Kami</h3><p class="mt-4 text-sm text-slate-300"><a href="mailto:grapick505@gmail.com">grapick505@gmail.com</a><br><a href="tel:+6281992699963">+62 819-9269-9963</a></p></div>
        </div>
    </footer>
    <a href="https://wa.me/6281992699963" target="_blank" rel="noopener noreferrer" class="fixed bottom-5 right-5 rounded-full bg-emerald-500 p-4 text-white shadow-xl" aria-label="WhatsApp"><i data-lucide="message-circle" class="h-6 w-6"></i></a>
    <script>lucide.createIcons();</script>
</body>
</html>
