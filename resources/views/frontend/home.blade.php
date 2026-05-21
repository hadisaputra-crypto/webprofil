@extends('layouts.app')

@section('title', 'NasMedia Publishing - Penerbit Buku Modern & Terpercaya')

@section('content')
<!-- Hero Section Modern -->
<section class="relative overflow-hidden pt-12 pb-24 md:py-32 bg-gradient-to-br from-slate-50 via-blue-50/30 to-white dark:from-dark-950 dark:via-dark-900/40 dark:to-dark-950 transition-colors">
    <!-- Decorative background elements -->
    <div class="absolute top-1/4 -left-64 w-96 h-96 bg-primary-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-1/4 -right-64 w-96 h-96 bg-secondary-500/10 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            
            <!-- Left Content Column -->
            <div class="lg:col-span-7 space-y-8 text-left">
                <!-- Promo badge -->
                <div class="inline-flex items-center space-x-2 bg-primary-50 dark:bg-primary-950/40 border border-primary-100 dark:border-primary-900/50 px-4 py-2 rounded-full text-xs font-semibold text-primary-600 dark:text-primary-400">
                    <i class="fa-solid fa-star text-secondary-500 animate-spin"></i>
                    <span>Penerbit Buku Standar IKAPI & ISO 9001:2015</span>
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold font-outfit tracking-tight text-slate-900 dark:text-white leading-tight">
                    Wujudkan Naskah Anda Menjadi <span class="text-gradient font-black">Buku Berkualitas</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed max-w-xl">
                    NasMedia membantu akademisi, novelis, guru, dan praktisi menerbitkan buku dengan standardisasi nasional, pengurusan ISBN resmi, editor profesional, dan jaminan distribusi luas.
                </p>

                <!-- Call to action buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-2">
                    <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number') }}?text=Halo%20NasMedia%2C%20saya%20ingin%20konsultasi%20menerbitkan%20buku%20baru." target="_blank" 
                       class="flex items-center justify-center space-x-3 px-8 py-4 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-2xl shadow-premium hover:shadow-premium-hover transform hover:-translate-y-0.5 transition-all text-base">
                        <i class="fa-brands fa-whatsapp text-xl"></i>
                        <span>Konsultasi Naskah Gratis</span>
                    </a>
                    <a href="{{ route('products') }}" 
                       class="flex items-center justify-center space-x-2 px-8 py-4 bg-white hover:bg-slate-50 dark:bg-dark-900 dark:hover:bg-dark-800 text-slate-700 dark:text-slate-200 font-bold rounded-2xl border border-slate-200 dark:border-dark-800 shadow-soft transform hover:-translate-y-0.5 transition-all text-base">
                        <span>Lihat Katalog Buku</span>
                        <i class="fa-solid fa-arrow-right text-sm"></i>
                    </a>
                </div>

                <!-- Trust Statistics info -->
                <div class="grid grid-cols-3 gap-6 pt-6 border-t border-slate-200 dark:border-dark-800 max-w-lg">
                    <div>
                        <p class="text-3xl font-extrabold text-primary-600 dark:text-primary-400 font-outfit">1,200+</p>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Buku Terbit</p>
                    </div>
                    <div>
                        <p class="text-3xl font-extrabold text-primary-600 dark:text-primary-400 font-outfit">850+</p>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Penulis Aktif</p>
                    </div>
                    <div>
                        <p class="text-3xl font-extrabold text-primary-600 dark:text-primary-400 font-outfit">99%</p>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Puas & Rekomendasi</p>
                    </div>
                </div>
            </div>

            <!-- Right Visual Mockups Column -->
            <div class="lg:col-span-5 relative mt-12 lg:mt-0 flex justify-center">
                <!-- Soft Glow behind mockup -->
                <div class="absolute inset-0 bg-gradient-to-tr from-primary-500/20 to-secondary-500/20 rounded-3xl filter blur-3xl transform rotate-6 scale-90"></div>
                
                <!-- Multi-layer Premium Book Showcase -->
                <div class="relative z-10 grid grid-cols-12 gap-4 w-full max-w-md items-center">
                    <div class="col-span-8 space-y-4">
                        <div class="bg-white dark:bg-dark-900 p-4 rounded-3xl shadow-premium border border-slate-100 dark:border-dark-800/80 transform hover:scale-105 transition-all duration-300">
                            <!-- Dummy book cover illustration with Tailwind CSS color block -->
                            <div class="aspect-[3/4] w-full rounded-2xl bg-gradient-to-br from-blue-700 to-indigo-900 p-6 flex flex-col justify-between text-white shadow-md relative overflow-hidden">
                                <div class="absolute -right-8 -top-8 w-24 h-24 bg-white/10 rounded-full"></div>
                                <div class="text-[10px] uppercase font-bold tracking-wider text-secondary-300">Pendidikan</div>
                                <div class="font-extrabold font-outfit text-base leading-snug">METODOLOGI PENELITIAN MODERN</div>
                                <div class="text-xs font-medium text-slate-200">Prof. Dr. Ahmad Suharto</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-4 space-y-4">
                        <div class="bg-white dark:bg-dark-900 p-3 rounded-2xl shadow-premium border border-slate-100 dark:border-dark-800/80 transform translate-y-6 hover:scale-105 transition-all duration-300">
                            <div class="aspect-[3/4] w-full rounded-xl bg-gradient-to-br from-amber-500 to-orange-700 p-4 flex flex-col justify-between text-white shadow-sm">
                                <div class="text-[8px] uppercase font-bold tracking-wider text-slate-100">Bisnis</div>
                                <div class="font-bold font-outfit text-xs leading-snug">BISNIS DIGITAL 5.0</div>
                                <div class="text-[9px] text-slate-200">Denny Wijaya</div>
                            </div>
                        </div>
                        <div class="bg-white dark:bg-dark-900 p-3 rounded-2xl shadow-premium border border-slate-100 dark:border-dark-800/80 transform -translate-y-4 hover:scale-105 transition-all duration-300">
                            <div class="aspect-[3/4] w-full rounded-xl bg-gradient-to-br from-purple-600 to-pink-700 p-4 flex flex-col justify-between text-white shadow-sm">
                                <div class="text-[8px] uppercase font-bold tracking-wider text-slate-100">Novel</div>
                                <div class="font-bold font-outfit text-xs leading-snug">SENJA DI KOTA TUA</div>
                                <div class="text-[9px] text-slate-200">Anisa Rahma</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Layanan Unggulan Section -->
<section class="py-24 bg-white dark:bg-dark-900 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Title and description -->
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-16">
            <h2 class="text-xs uppercase font-extrabold tracking-widest text-primary-600 dark:text-primary-400">Layanan Penerbitan</h2>
            <p class="text-3xl sm:text-4xl font-extrabold font-outfit tracking-tight text-slate-900 dark:text-white">
                Solusi Lengkap untuk Naskah Anda
            </p>
            <p class="text-base text-slate-500 dark:text-slate-400">
                Kami menyediakan ekosistem penerbitan terlengkap dari hulu ke hilir untuk memastikan naskah Anda berdaya saing tinggi.
            </p>
        </div>

        <!-- Grid of Services -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $service)
            <div class="group bg-slate-50 dark:bg-dark-950 p-8 rounded-3xl shadow-soft hover:shadow-premium hover:-translate-y-1 transform transition-all duration-300 border border-slate-100 dark:border-dark-800">
                <div class="w-12 h-12 rounded-2xl bg-primary-100 dark:bg-primary-950/60 text-primary-600 dark:text-primary-400 flex items-center justify-center mb-6 group-hover:bg-primary-600 group-hover:text-white transition-all duration-300 shadow-sm">
                    @if($service->icon === 'book-open')
                        <i class="fa-solid fa-book-open text-xl"></i>
                    @elseif($service->icon === 'pencil-square')
                        <i class="fa-solid fa-pen-to-square text-xl"></i>
                    @elseif($service->icon === 'document-check')
                        <i class="fa-solid fa-file-shield text-xl"></i>
                    @elseif($service->icon === 'paint-brush')
                        <i class="fa-solid fa-palette text-xl"></i>
                    @elseif($service->icon === 'globe-alt')
                        <i class="fa-solid fa-globe text-xl"></i>
                    @else
                        <i class="fa-solid fa-laptop-code text-xl"></i>
                    @endif
                </div>
                <h3 class="text-xl font-bold font-outfit text-slate-900 dark:text-white mb-3 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors">
                    {{ $service->title }}
                </h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed mb-6">
                    {{ $service->excerpt }}
                </p>
                <a href="{{ route('service.show', $service->slug) }}" class="inline-flex items-center space-x-2 text-sm font-bold text-primary-600 dark:text-primary-400 group-hover:translate-x-1.5 transition-transform duration-300">
                    <span>Selengkapnya</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Keunggulan Perusahaan Section -->
<section class="py-24 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
            
            <!-- Left Info column -->
            <div class="lg:col-span-6 space-y-8">
                <div class="space-y-4">
                    <h2 class="text-xs uppercase font-extrabold tracking-widest text-primary-600 dark:text-primary-400">Kenapa NasMedia?</h2>
                    <p class="text-3xl sm:text-4xl font-extrabold font-outfit tracking-tight text-slate-900 dark:text-white">
                        Kualitas Premium Tanpa Kompromi
                    </p>
                    <p class="text-base text-slate-500 dark:text-slate-400 leading-relaxed">
                        Kami paham bahwa buku Anda adalah portofolio intelektual berharga. Oleh karena itu, kami memberikan jaminan mutu terbaik dalam setiap sentuhan proses penerbitan.
                    </p>
                </div>

                <!-- Core Value List -->
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <h4 class="font-bold font-outfit text-slate-900 dark:text-white text-base">ISBN Resmi Perpusnas</h4>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Naskah Anda didaftarkan secara legal dan resmi di Perpustakaan Nasional RI.</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <h4 class="font-bold font-outfit text-slate-900 dark:text-white text-base">Editor Berpengalaman</h4>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Review tata bahasa, diksi, dan logika kalimat oleh editor berpengalaman dan bersertifikasi BNSP.</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 rounded-full bg-emerald-100 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <h4 class="font-bold font-outfit text-slate-900 dark:text-white text-base">Distribusi Toko Buku & Marketplace</h4>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Buku Anda akan didistribusikan secara online dan offline ke Gramedia serta platform e-book.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Interactive Graphic column -->
            <div class="lg:col-span-6 grid grid-cols-2 gap-6">
                <!-- Feature 1 -->
                <div class="bg-white dark:bg-dark-900 p-8 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft hover:shadow-premium hover:-translate-y-1 transform transition-all duration-300">
                    <div class="w-12 h-12 rounded-2xl bg-secondary-100 dark:bg-secondary-950/40 text-secondary-600 dark:text-secondary-400 flex items-center justify-center mb-6">
                        <i class="fa-solid fa-award text-xl"></i>
                    </div>
                    <h3 class="font-bold font-outfit text-slate-900 dark:text-white mb-2">Penerbit Kredibel</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Terdaftar resmi IKAPI sejak tahun 2018 dengan standar kredibilitas nasional terjamin.</p>
                </div>
                <!-- Feature 2 -->
                <div class="bg-white dark:bg-dark-900 p-8 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft hover:shadow-premium hover:-translate-y-1 transform transition-all duration-300 translate-y-6">
                    <div class="w-12 h-12 rounded-2xl bg-primary-100 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 flex items-center justify-center mb-6">
                        <i class="fa-solid fa-rocket text-xl"></i>
                    </div>
                    <h3 class="font-bold font-outfit text-slate-900 dark:text-white mb-2">Proses Cepat</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Estimasi waktu pengerjaan 14-20 hari kerja dari naskah masuk hingga proses cetak awal.</p>
                </div>
                <!-- Feature 3 -->
                <div class="bg-white dark:bg-dark-900 p-8 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft hover:shadow-premium hover:-translate-y-1 transform transition-all duration-300">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-6">
                        <i class="fa-solid fa-shield-halved text-xl"></i>
                    </div>
                    <h3 class="font-bold font-outfit text-slate-900 dark:text-white mb-2">Royalti Transparan</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Sistem bagi hasil dan pembayaran royalti berkala yang transparan untuk setiap penjualan.</p>
                </div>
                <!-- Feature 4 -->
                <div class="bg-white dark:bg-dark-900 p-8 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft hover:shadow-premium hover:-translate-y-1 transform transition-all duration-300 translate-y-6">
                    <div class="w-12 h-12 rounded-2xl bg-rose-100 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 flex items-center justify-center mb-6">
                        <i class="fa-solid fa-percent text-xl"></i>
                    </div>
                    <h3 class="font-bold font-outfit text-slate-900 dark:text-white mb-2">Tanpa Min. Cetak</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">Mendukung Print On Demand (POD), Anda bisa mencetak buku sesuai pesanan tanpa beban stok.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Produk Buku Terbaru Section -->
<section class="py-24 bg-white dark:bg-dark-900 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-16 gap-6">
            <div class="space-y-4">
                <h2 class="text-xs uppercase font-extrabold tracking-widest text-primary-600 dark:text-primary-400">Rilis Terbaru</h2>
                <p class="text-3xl sm:text-4xl font-extrabold font-outfit tracking-tight text-slate-900 dark:text-white">
                    Buku Terbaru Bulan Ini
                </p>
            </div>
            <a href="{{ route('products') }}" class="flex items-center space-x-2 bg-slate-100 hover:bg-slate-200 dark:bg-dark-800 dark:hover:bg-dark-700 px-5 py-3 rounded-2xl font-bold text-sm text-slate-700 dark:text-slate-200 transition-all shadow-soft">
                <span>Lihat Semua Buku</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <!-- Book Card Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
            <div class="group bg-white dark:bg-dark-900 rounded-3xl border border-slate-100 dark:border-dark-800 overflow-hidden shadow-soft hover:shadow-premium hover:-translate-y-1 transform transition-all duration-300 flex flex-col h-full">
                <!-- Cover container -->
                <div class="aspect-[3/4] bg-slate-50 dark:bg-dark-950 p-4 relative overflow-hidden flex items-center justify-center">
                    @if($product->cover_image)
                        <img src="{{ asset('storage/' . $product->cover_image) }}" alt="{{ $product->title }}" class="h-4/5 object-contain rounded-lg shadow-md group-hover:scale-105 transition-transform duration-300">
                    @else
                        <!-- Premium Tailwind Book Cover Placeholder -->
                        <div class="h-4/5 w-3/4 rounded-lg bg-gradient-to-br from-primary-600 to-indigo-800 p-4 flex flex-col justify-between text-white shadow-md relative overflow-hidden">
                            <div class="absolute -right-8 -top-8 w-16 h-16 bg-white/10 rounded-full"></div>
                            <div class="text-[8px] uppercase font-bold tracking-widest text-secondary-300">{{ $product->category->name ?? 'Buku' }}</div>
                            <div class="font-extrabold font-outfit text-xs leading-snug text-slate-100">{{ $product->title }}</div>
                            <div class="text-[8px] text-slate-200">{{ $product->author }}</div>
                        </div>
                    @endif
                    <!-- Category Badge -->
                    <span class="absolute top-4 left-4 bg-slate-900/80 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1 rounded-full">
                        {{ $product->category->name ?? 'Buku' }}
                    </span>
                    <!-- Special Discount Badge -->
                    @if($product->sale_price)
                        <span class="absolute top-4 right-4 bg-secondary-500 text-slate-900 text-[10px] font-extrabold px-3 py-1 rounded-full shadow-md animate-pulse">
                            PROMO
                        </span>
                    @endif
                </div>
                <!-- Content info -->
                <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <p class="text-xs font-semibold text-slate-400">{{ $product->author }}</p>
                        <h3 class="font-bold font-outfit text-slate-900 dark:text-white text-base leading-snug group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors line-clamp-2">
                            <a href="{{ route('product.show', $product->slug) }}">{{ $product->title }}</a>
                        </h3>
                    </div>
                    
                    <div class="space-y-4">
                        <!-- Prices section -->
                        <div class="flex items-baseline space-x-2">
                            @if($product->sale_price)
                                <span class="text-lg font-extrabold text-primary-600 dark:text-primary-400">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                <span class="text-xs text-slate-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @else
                                <span class="text-lg font-extrabold text-slate-900 dark:text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @endif
                        </div>

                        <!-- CTA WhatsApp Buy Button -->
                        <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number') }}?text=Halo%20NasMedia%2C%20saya%20ingin%20memesan%20buku%3A%20{{ urlencode($product->title) }}" 
                           target="_blank"
                           class="w-full flex items-center justify-center space-x-2 py-3 rounded-2xl bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 hover:bg-primary-600 hover:text-white font-bold text-xs transition-all duration-300">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                            <span>Pesan via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Promo Section Banner -->
@if(count($promos) > 0)
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        @foreach($promos as $promo)
        <div class="bg-gradient-to-r from-primary-900 via-primary-800 to-indigo-950 rounded-3xl p-8 md:p-12 relative overflow-hidden shadow-2xl border border-primary-800 flex flex-col md:flex-row items-center justify-between gap-8">
            <!-- Decorative circle -->
            <div class="absolute -right-24 -bottom-24 w-96 h-96 bg-secondary-500/10 rounded-full blur-3xl"></div>
            
            <div class="space-y-6 relative z-10 text-left max-w-2xl">
                <span class="inline-block bg-secondary-500 text-slate-900 text-xs font-extrabold px-4 py-2 rounded-full tracking-wider uppercase">
                    PROMO TERBARU
                </span>
                <h3 class="text-3xl sm:text-4xl font-extrabold font-outfit text-white leading-tight">
                    {{ $promo->title }}
                </h3>
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                    {{ Str::limit($promo->description, 150) }}
                </p>
                <div class="flex flex-wrap items-center gap-3">
                    @if($promo->promo_code)
                        <div class="bg-white/10 border border-white/20 px-4 py-2.5 rounded-xl flex items-center space-x-2">
                            <span class="text-xs text-slate-300 uppercase tracking-wider">Kode:</span>
                            <span class="text-sm font-extrabold text-secondary-400 tracking-wider">{{ $promo->promo_code }}</span>
                        </div>
                    @endif
                    @if($promo->end_date)
                        <p class="text-xs text-slate-400">Berlaku sampai: <strong class="text-slate-200">{{ $promo->end_date->format('d M Y') }}</strong></p>
                    @endif
                </div>
            </div>

            <div class="relative z-10 flex-shrink-0">
                <a href="{{ route('promo.show', $promo->slug) }}" 
                   class="px-8 py-4 bg-secondary-500 hover:bg-secondary-600 text-slate-900 font-extrabold rounded-2xl shadow-lg transform hover:-translate-y-0.5 transition-all text-base block text-center whitespace-nowrap">
                    Ambil Promo
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- Testimoni Slider Section -->
<section class="py-24 bg-white dark:bg-dark-900 transition-colors overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-16">
            <h2 class="text-xs uppercase font-extrabold tracking-widest text-primary-600 dark:text-primary-400">Testimoni</h2>
            <p class="text-3xl sm:text-4xl font-extrabold font-outfit tracking-tight text-slate-900 dark:text-white">
                Apa Kata Para Penulis Kami?
            </p>
        </div>

        <!-- Swiper testimonial slider container -->
        <div class="swiper testimonialSwiper pb-16">
            <div class="swiper-wrapper">
                @foreach($testimonials as $testi)
                <div class="swiper-slide h-auto">
                    <div class="bg-slate-50 dark:bg-dark-950 p-8 md:p-10 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft flex flex-col justify-between h-full space-y-8">
                        <p class="text-slate-600 dark:text-slate-300 text-sm md:text-base leading-relaxed italic">
                            "{{ $testi->content }}"
                        </p>
                        
                        <div class="flex items-center space-x-4">
                            @if($testi->avatar)
                                <img src="{{ asset('storage/' . $testi->avatar) }}" alt="{{ $testi->name }}" class="w-12 h-12 rounded-2xl object-cover">
                            @else
                                <div class="w-12 h-12 rounded-2xl bg-primary-100 dark:bg-primary-950 text-primary-600 dark:text-primary-400 flex items-center justify-center font-extrabold">
                                    {{ substr($testi->name, 0, 1) }}
                                </div>
                            @endif
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white text-sm md:text-base font-outfit">{{ $testi->name }}</h4>
                                <p class="text-xs text-slate-400 font-semibold">{{ $testi->position }} {{ $testi->company ? 'at ' . $testi->company : '' }}</p>
                                <!-- Stars rating -->
                                <div class="flex items-center space-x-0.5 mt-1 text-xs text-secondary-500">
                                    @for($i = 0; $i < $testi->rating; $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <!-- Pagination bullets -->
            <div class="swiper-pagination"></div>
        </div>

    </div>
</section>

<!-- Artikel Terbaru Section -->
<section class="py-24 bg-slate-50 dark:bg-dark-950 transition-colors border-t border-slate-200/50 dark:border-dark-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-16 gap-6">
            <div class="space-y-4">
                <h2 class="text-xs uppercase font-extrabold tracking-widest text-primary-600 dark:text-primary-400">Blog & Berita</h2>
                <p class="text-3xl sm:text-4xl font-extrabold font-outfit tracking-tight text-slate-900 dark:text-white">
                    Tips & Informasi Kepenulisan
                </p>
            </div>
            <a href="{{ route('articles') }}" class="flex items-center space-x-2 bg-white hover:bg-slate-50 dark:bg-dark-900 dark:hover:bg-dark-800 border border-slate-200 dark:border-dark-800 px-5 py-3 rounded-2xl font-bold text-sm text-slate-700 dark:text-slate-200 transition-all shadow-soft">
                <span>Lihat Semua Artikel</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <!-- Articles list grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($articles as $art)
            <article class="group bg-white dark:bg-dark-900 rounded-3xl border border-slate-100 dark:border-dark-800 overflow-hidden shadow-soft hover:shadow-premium hover:-translate-y-1 transform transition-all duration-300 flex flex-col h-full">
                <!-- Thumbnail -->
                <div class="aspect-[16/10] bg-slate-50 dark:bg-dark-950 relative overflow-hidden flex items-center justify-center">
                    @if($art->featured_image)
                        <img src="{{ asset('storage/' . $art->featured_image) }}" alt="{{ $art->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <!-- Gradient Placeholder -->
                        <div class="w-full h-full bg-gradient-to-br from-primary-600 to-indigo-700 p-6 flex flex-col justify-between text-white relative">
                            <i class="fa-solid fa-newspaper text-4xl text-white/20 absolute bottom-4 right-4"></i>
                            <span class="text-xs bg-white/10 border border-white/20 px-3 py-1 rounded-full w-max text-slate-200 font-bold">
                                {{ $art->category->name ?? 'Tips Menulis' }}
                            </span>
                            <div class="font-extrabold font-outfit text-sm line-clamp-2 leading-snug">{{ $art->title }}</div>
                        </div>
                    @endif
                </div>
                <!-- Details content -->
                <div class="p-6 md:p-8 flex-grow flex flex-col justify-between space-y-6">
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3 text-xs font-semibold text-slate-400">
                            <span>{{ $art->published_at ? $art->published_at->format('d M Y') : $art->created_at->format('d M Y') }}</span>
                            <span>•</span>
                            <span>{{ $art->views }} Kali Dibaca</span>
                        </div>
                        <h3 class="font-bold font-outfit text-slate-900 dark:text-white text-lg leading-snug group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors line-clamp-2">
                            <a href="{{ route('article.show', $art->slug) }}">{{ $art->title }}</a>
                        </h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 line-clamp-2 leading-relaxed">
                            {{ $art->excerpt }}
                        </p>
                    </div>

                    <a href="{{ route('article.show', $art->slug) }}" class="inline-flex items-center space-x-2 text-sm font-bold text-primary-600 dark:text-primary-400">
                        <span>Baca Artikel</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA WhatsApp Section -->
<section class="py-20 bg-white dark:bg-dark-900 transition-colors">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl p-10 md:p-16 text-center text-white relative overflow-hidden shadow-2xl shadow-emerald-500/10">
            <!-- Background overlay circles -->
            <div class="absolute -left-20 -top-20 w-80 h-80 bg-white/5 rounded-full blur-2xl"></div>
            
            <div class="relative z-10 max-w-2xl mx-auto space-y-8">
                <i class="fa-brands fa-whatsapp text-5xl text-white/90"></i>
                <h3 class="text-3xl md:text-4xl font-extrabold font-outfit leading-tight">
                    Mulai Konsultasi Penerbitan Naskah Anda Secara Gratis!
                </h3>
                <p class="text-sm md:text-base text-white/80 leading-relaxed">
                    Punya ide naskah, tulisan setengah jadi, atau draf lengkap? Hubungi Customer Support kami sekarang untuk panduan proses, estimasi biaya cetak, dan konsultasi gratis!
                </p>
                <div class="pt-2">
                    <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number') }}?text=Halo%20NasMedia%2C%20saya%20ingin%20konsultasi%20mewujudkan%20naskah%20buku%20saya." 
                       target="_blank" 
                       class="inline-flex items-center space-x-3 px-8 py-4 bg-white hover:bg-slate-50 text-slate-900 font-extrabold rounded-2xl shadow-lg transform hover:-translate-y-0.5 transition-all text-base">
                        <i class="fa-brands fa-whatsapp text-emerald-500 text-2xl"></i>
                        <span>Chat WhatsApp Sekarang</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.testimonialSwiper', {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                }
            }
        });
    });
</script>
@endpush
