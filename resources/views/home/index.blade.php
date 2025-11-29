@extends('layouts.app')

@section('content')

<section id="home-page" class="page active">

    {{-- === HERO SECTION === --}}
    {{-- ... (kode hero section Anda yang sudah disesuaikan) ... --}}
    <div class="bg-gradient-to-br from-indigo-600 to-purple-700 text-white pt-24 pb-16 relative overflow-hidden -mb-1"> 
        <div class="container mx-auto px-4 max-w-5xl"> 
            <div class="grid md:grid-cols-3 gap-8 items-center"> 
                <div class="col-span-2 text-center md:text-left"> 
                    <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
                        Selamat Datang, <span class="text-yellow-300">Tim Marketing!</span>
                    </h1>
                    <p class="mt-4 text-lg text-indigo-100 max-w-lg mx-auto md:mx-0"> 
                        Ini adalah dashboard pusat untuk semua update, rutinitas, dan jadwal harian kita. Mari buat progres setiap hari.
                    </p>
                    <a href="{{ route('media.index') }}" class="mt-8 inline-block bg-yellow-400 text-indigo-700 font-bold py-2.5 px-6 rounded-full text-lg hover:bg-yellow-300 transition-all shadow-lg transform hover:scale-105"> 
                        Lihat Update Terbaru
                    </a>
                </div>
                <div class="col-span-1 flex justify-center mt-8 md:mt-0 md:self-end" style="margin-bottom: 2rem;"> 
                    @if ($hero && $hero->image_url)
                        <img src="{{ asset('storage/' . $hero->image_url) }}" 
                             alt="Dashboard MarkeTool" 
                             class="rounded-lg shadow-2xl border-4 border-white transform md:rotate-3 max-h-[400px] w-full object-cover"> 
                    @else
                        <img src="https://placehold.co/400x500/FFFFFF/333333?text=MarkeTool+App&font=inter" 
                             alt="Dashboard MarkeTool" 
                             class="rounded-lg shadow-2xl border-4 border-white transform md:rotate-3 max-h-[400px] w-full object-cover">
                    @endif
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 w-full" style="z-index: 1;"> 
            <svg width="100%" viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="filter: drop-shadow(0 0px 0px white);">
                <path d="M0 100C0 100 360 0 720 0C1080 0 1440 100 1440 100H0Z" fill="#f9fafb"/>
            </svg>
        </div>
    </div>
    {{-- === AKHIR HERO SECTION === --}}


    <div class="bg-gray-50 py-12 md:py-16 relative z-0"> 
        <div class="container mx-auto px-4 max-w-5xl"> 
            
            {{-- === MEDIA UPDATES SECTION (STATIC) === --}}
            {{-- Menggunakan konten statis sesuai permintaan sebelumnya --}}
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-10">Media Updates</h2> 
            
            <div class="mb-10"> 
                <div class="flex justify-between items-center mb-4"> 
                    <div class="flex items-center gap-2"> 
                        <svg class="w-7 h-7 text-yellow-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M16 16v-4a4 4 0 00-4-4H8a4 4 0 00-4 4v4h12z" /></svg>
                        <h3 class="text-xl font-semibold">Daily Hack</h3> 
                    </div>
                    <a href="{{ route('media.index') }}" class="bg-yellow-400 hover:bg-yellow-500 text-indigo-700 font-semibold py-1.5 px-3 rounded-lg transition duration-300 text-sm">Selengkapnya →</a> 
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"> 
                    <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl overflow-hidden transform hover:-translate-y-1 transition duration-300"> 
                        <img src="https://placehold.co/600x400/6366F1/FFFFFF?text=Daily+Hack" alt="Video thumbnail" class="w-full h-40 object-cover"> 
                        <div class="p-4"> 
                            <h4 class="font-bold text-base mb-1">5 AI Tools to Automate Content</h4> 
                            <p class="text-gray-600 text-xs">Boost your productivity with these amazing AI tools.</p> 
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl overflow-hidden transform hover:-translate-y-1 transition duration-300">
                        <img src="https://placehold.co/600x400/FBC531/3730A3?text=Daily+Hack" alt="Image post" class="w-full h-40 object-cover">
                        <div class="p-4">
                            <h4 class="font-bold text-base mb-1">The Perfect Instagram Post Checklist</h4>
                            <p class="text-gray-600 text-xs">Never miss a step before hitting 'publish'.</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg hover:-translate-y-1 transition duration-300 overflow-hidden transform">
                        <img src="https://placehold.co/600x400/6366F1/FFFFFF?text=Daily+Hack" alt="Video thumbnail" class="w-full h-40 object-cover"> 
                        <div class="p-4"> 
                            <h4 class="font-bold text-base mb-1">Quick Guide to SEO Keywords</h4> 
                            <p class="text-gray-600 text-xs">Find the best keywords for your articles in minutes.</p> 
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-10">
                <div class="flex justify-between items-center mb-4">
                    <div class="flex items-center gap-2">
                        <svg class="w-7 h-7 text-indigo-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        <h3 class="text-xl font-semibold">Review</h3>
                    </div>
                    <a href="{{ route('media.index') }}" class="bg-yellow-400 hover:bg-yellow-500 text-indigo-700 font-semibold py-1.5 px-3 rounded-lg transition duration-300 text-sm">Selengkapnya →</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-white rounded-xl shadow-lg hover:-translate-y-1 transition duration-300 overflow-hidden transform">
                        <img src="https://placehold.co/600x400/A78BFA/FFFFFF?text=Review" alt="Gadget review" class="w-full h-40 object-cover">
                        <div class="p-4"><h4 class="font-bold text-base mb-1">Is the New iPhone Camera Worth It?</h4><p class="text-gray-600 text-xs">A deep dive into the latest camera features for creators.</p></div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg hover:-translate-y-1 transition duration-300 overflow-hidden transform">
                        <img src="https://placehold.co/600x400/FBC531/3730A3?text=Review" alt="Software review" class="w-full h-40 object-cover">
                        <div class="p-4"><h4 class="font-bold text-base mb-1">Figma vs. Canva for Social Media</h4><p class="text-gray-600 text-xs">Which design tool reigns supreme for marketers?</p></div>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex justify-between items-center mb-4">
                    <div class="flex items-center gap-2">
                        <svg class="w-7 h-7 text-purple-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>
                        <h3 class="text-xl font-semibold">Jago Vokasi</h3>
                    </div>
                    <a href="{{ route('media.index') }}" class="bg-yellow-400 hover:bg-yellow-500 text-indigo-700 font-semibold py-1.5 px-3 rounded-lg transition duration-300 text-sm">Selengkapnya →</a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-white rounded-xl shadow-lg hover:-translate-y-1 transition duration-300 overflow-hidden transform">
                        <img src="https://placehold.co/600x400/8B5CF6/FFFFFF?text=Webinar" alt="Webinar" class="w-full h-40 object-cover">
                        <div class="p-4"><h4 class="font-bold text-base mb-1">Webinar: Digital Marketing 101</h4><p class="text-gray-600 text-xs">Learn the fundamentals from industry experts.</p></div>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg hover:-translate-y-1 transition duration-300 overflow-hidden transform">
                        <img src="https://placehold.co/600x400/FBC531/3730A3?text=Workshop" alt="Workshop" class="w-full h-40 object-cover">
                        <div class="p-4"><h4 class="font-bold text-base mb-1">Workshop: Public Speaking</h4><p class="text-gray-600 text-xs">Master the art of confident communication.</p></div>
                    </div>
                </div>
            </div>
            {{-- === AKHIR BAGIAN MEDIA STATIC === --}}


     {{-- === TIM MARKETING SECTION (SPLIT CARD STYLE) === --}}
<div class="mt-24"> 
    <h2 class="text-3xl md:text-4xl font-bold text-center mb-12">Tim Marketing Kami</h2>
    
    {{-- Gap antar kartu diperbesar sedikit agar tidak terlalu padat --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 max-w-5xl mx-auto">
        @forelse ($teamMembers as $member)
            @php
                $isEven = $loop->iteration % 2 == 0; 

                if ($isEven) {
                    // TEMA KUNING (Untuk urutan Genap)
                    $cardBg = 'bg-yellow-400';
                    $nameColor = 'text-indigo-900';
                    $roleColor = 'text-indigo-800/70';
                } else {
                    // TEMA UNGU (Untuk urutan Ganjil)
                    $cardBg = 'bg-indigo-600';
                    $nameColor = 'text-white';
                    $roleColor = 'text-indigo-200';
                }
            @endphp

            {{-- WRAPPER UTAMA (Flex Column agar Foto & Nama terpisah) --}}
            <div class="flex flex-col gap-3 group cursor-pointer">
                
                {{-- 1. KOTAK GAMBAR (Terpisah) --}}
                {{-- border-4 border-white = Garis putih tebal di sekeliling --}}
                <div class="h-60 w-full bg-gray-100 rounded-2xl overflow-hidden relative 
                            border-4 border-white shadow-lg 
                            transform transition-transform duration-300 group-hover:-translate-y-1">
                    
                    <img src="{{ asset('storage/' . $member->photo_url) }}" 
                         alt="{{ $member->name }}" 
                         class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-110">
                </div>
                
                {{-- 2. KOTAK NAMA (Terpisah di bawahnya) --}}
                {{-- Menggunakan warna selang-seling + Border Putih Tebal --}}
                <div class="{{ $cardBg }} rounded-2xl border-4 border-white shadow-md p-3 text-center
                            transform transition-transform duration-300 group-hover:-translate-y-1">
                    
                    <h4 class="font-bold text-lg {{ $nameColor }} leading-tight">
                        {{ $member->name }}
                    </h4>
                    <p class="text-xs font-bold uppercase tracking-widest mt-1 {{ $roleColor }}">
                        {{ $member->role }}
                    </p>
                </div>

            </div>
        @empty
            {{-- Tampilan Kosong --}}
            <div class="col-span-full flex flex-col gap-3 items-center justify-center p-8">
                <div class="h-32 w-32 bg-gray-100 rounded-2xl border-4 border-white shadow-lg flex items-center justify-center">
                    <span class="text-4xl">?</span>
                </div>
                <div class="bg-indigo-600 rounded-2xl border-4 border-white shadow-md p-4 text-center w-64">
                    <h4 class="font-bold text-white">Belum Ada Tim</h4>
                    <a href="/admin/team-members/create" class="text-xs text-yellow-300 hover:underline mt-1 block">
                        + Tambah Anggota
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>
{{-- === AKHIR TIM MARKETING SECTION === --}}
        </div>
    </div>
</section>

@endsection