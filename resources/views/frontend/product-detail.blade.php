@extends('layouts.app')

@section('title', $product->title . ' - NasMedia Publishing')
@section('meta_description', $product->excerpt ?? '')

@section('content')
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Book details main container -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start mb-20">
            <!-- Cover image and gallery column -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="bg-white dark:bg-dark-900 p-8 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-premium w-full max-w-md flex flex-col items-center">
                    @if($product->cover_image)
                        <img src="{{ asset('storage/' . $product->cover_image) }}" alt="{{ $product->title }}" class="w-3/4 object-contain rounded-2xl shadow-lg">
                    @else
                        <div class="aspect-[3/4] w-3/4 rounded-2xl bg-gradient-to-br from-primary-600 to-indigo-800 p-6 flex flex-col justify-between text-white shadow-xl relative overflow-hidden">
                            <div class="absolute -right-8 -top-8 w-24 h-24 bg-white/10 rounded-full"></div>
                            <div class="text-[10px] uppercase font-bold tracking-widest text-secondary-300">{{ $product->category->name ?? 'Buku' }}</div>
                            <div class="font-extrabold font-outfit text-lg leading-snug text-slate-100">{{ $product->title }}</div>
                            <div class="text-xs text-slate-200">{{ $product->author }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Content info, specs & pricing column -->
            <div class="lg:col-span-7 space-y-8">
                <div class="space-y-4 text-left">
                    <span class="inline-block bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 text-xs font-bold px-3 py-1.5 rounded-full">
                        {{ $product->category->name ?? 'Kategori' }}
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold font-outfit text-slate-900 dark:text-white leading-tight">
                        {{ $product->title }}
                    </h1>
                    <p class="text-sm font-semibold text-slate-400">Oleh: <strong class="text-slate-600 dark:text-slate-200">{{ $product->author ?? 'Penulis' }}</strong></p>
                </div>

                <!-- Pricing Card -->
                <div class="bg-white dark:bg-dark-900 p-6 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft flex items-center justify-between gap-6">
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Harga Buku</p>
                        <div class="flex items-baseline space-x-2 mt-1">
                            @if($product->sale_price)
                                <span class="text-2xl sm:text-3xl font-extrabold text-primary-600 dark:text-primary-400">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                <span class="text-sm text-slate-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @else
                                <span class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @endif
                        </div>
                    </div>
                    
                    <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number') }}?text=Halo%20NasMedia%2C%20saya%20ingin%20memesan%20buku%3A%20{{ urlencode($product->title) }}" 
                       target="_blank" 
                       class="flex items-center space-x-2 px-6 py-4 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-2xl shadow-premium transform hover:-translate-y-0.5 transition-all text-sm">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        <span>Pesan via WhatsApp</span>
                    </a>
                </div>

                <!-- Specifications Metadata table -->
                <div class="bg-white dark:bg-dark-900 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft p-6">
                    <h3 class="font-bold font-outfit text-slate-900 dark:text-white mb-4 text-sm uppercase tracking-wider">Spesifikasi Buku</h3>
                    <div class="grid grid-cols-2 gap-y-4 gap-x-6 text-sm">
                        <div class="border-b border-slate-100 dark:border-dark-800 pb-2">
                            <span class="text-slate-400 block text-xs font-semibold">Penerbit</span>
                            <span class="text-slate-700 dark:text-slate-200 font-bold mt-1 block">{{ $product->publisher ?? 'NasMedia Publishing' }}</span>
                        </div>
                        <div class="border-b border-slate-100 dark:border-dark-800 pb-2">
                            <span class="text-slate-400 block text-xs font-semibold">Tahun Terbit</span>
                            <span class="text-slate-700 dark:text-slate-200 font-bold mt-1 block">{{ $product->year ?? '-' }}</span>
                        </div>
                        <div class="border-b border-slate-100 dark:border-dark-800 pb-2">
                            <span class="text-slate-400 block text-xs font-semibold">ISBN</span>
                            <span class="text-slate-700 dark:text-slate-200 font-bold mt-1 block">{{ $product->isbn ?? '-' }}</span>
                        </div>
                        <div class="border-b border-slate-100 dark:border-dark-800 pb-2">
                            <span class="text-slate-400 block text-xs font-semibold">Jumlah Halaman</span>
                            <span class="text-slate-700 dark:text-slate-200 font-bold mt-1 block">{{ $product->pages_count ?? '-' }} Halaman</span>
                        </div>
                        <div class="border-b border-slate-100 dark:border-dark-800 pb-2">
                            <span class="text-slate-400 block text-xs font-semibold">Berat</span>
                            <span class="text-slate-700 dark:text-slate-200 font-bold mt-1 block">{{ $product->weight ?? '-' }}</span>
                        </div>
                        <div class="border-b border-slate-100 dark:border-dark-800 pb-2">
                            <span class="text-slate-400 block text-xs font-semibold">Dimensi</span>
                            <span class="text-slate-700 dark:text-slate-200 font-bold mt-1 block">{{ $product->dimensions ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Description / Synopsis -->
                <div class="bg-white dark:bg-dark-900 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft p-8 space-y-4">
                    <h3 class="font-bold font-outfit text-slate-900 dark:text-white text-lg">Sinopsis & Deskripsi</h3>
                    <div class="prose dark:prose-invert max-w-none text-slate-600 dark:text-slate-300 leading-relaxed text-sm">
                        {!! $product->description !!}
                    </div>
                </div>
            </div>
        </div>

        <!-- Related products section -->
        @if($relatedProducts->count() > 0)
        <div class="space-y-8 pt-12 border-t border-slate-200 dark:border-dark-900">
            <h2 class="text-2xl font-extrabold font-outfit text-slate-900 dark:text-white text-left">Buku Terkait Lainnya</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                <div class="group bg-white dark:bg-dark-900 rounded-3xl border border-slate-100 dark:border-dark-800 overflow-hidden shadow-soft hover:shadow-premium hover:-translate-y-1 transform transition-all duration-300 flex flex-col h-full">
                    <!-- Cover container -->
                    <div class="aspect-[3/4] bg-slate-50 dark:bg-dark-950 p-4 relative overflow-hidden flex items-center justify-center">
                        @if($related->cover_image)
                            <img src="{{ asset('storage/' . $related->cover_image) }}" alt="{{ $related->title }}" class="h-4/5 object-contain rounded-lg shadow-md group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="h-4/5 w-3/4 rounded-lg bg-gradient-to-br from-primary-600 to-indigo-800 p-4 flex flex-col justify-between text-white shadow-md relative overflow-hidden">
                                <div class="absolute -right-8 -top-8 w-16 h-16 bg-white/10 rounded-full"></div>
                                <div class="text-[8px] uppercase font-bold tracking-widest text-secondary-300">{{ $related->category->name ?? 'Buku' }}</div>
                                <div class="font-extrabold font-outfit text-xs leading-snug text-slate-100">{{ $related->title }}</div>
                                <div class="text-[8px] text-slate-200">{{ $related->author }}</div>
                            </div>
                        @endif
                        <span class="absolute top-4 left-4 bg-slate-900/80 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1 rounded-full">
                            {{ $related->category->name ?? 'Buku' }}
                        </span>
                    </div>
                    <!-- Content info -->
                    <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <p class="text-xs font-semibold text-slate-400">{{ $related->author }}</p>
                            <h3 class="font-bold font-outfit text-slate-900 dark:text-white text-base leading-snug group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors line-clamp-2">
                                <a href="{{ route('product.show', $related->slug) }}">{{ $related->title }}</a>
                            </h3>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="flex items-baseline space-x-2">
                                @if($related->sale_price)
                                    <span class="text-lg font-extrabold text-primary-600 dark:text-primary-400">Rp {{ number_format($related->sale_price, 0, ',', '.') }}</span>
                                    <span class="text-xs text-slate-400 line-through">Rp {{ number_format($related->price, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-lg font-extrabold text-slate-900 dark:text-white">Rp {{ number_format($related->price, 0, ',', '.') }}</span>
                                @endif
                            </div>

                            <a href="{{ route('product.show', $related->slug) }}" 
                               class="w-full flex items-center justify-center space-x-2 py-3 rounded-2xl bg-primary-50 dark:bg-primary-950/40 text-primary-600 dark:text-primary-400 hover:bg-primary-600 hover:text-white font-bold text-xs transition-all duration-300">
                                <span>Detail Buku</span>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>
@endsection
