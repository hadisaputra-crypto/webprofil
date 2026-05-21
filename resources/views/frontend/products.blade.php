@extends('layouts.app')

@section('title', 'Katalog Buku - NasMedia Publishing')

@section('content')
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-16">
            <h1 class="text-3xl sm:text-5xl font-extrabold font-outfit text-slate-900 dark:text-white">
                Katalog Buku
            </h1>
            <p class="text-sm sm:text-base text-slate-500 uppercase tracking-widest font-bold text-primary-600 dark:text-primary-400">
                Temukan Buku Terbaik Terbitan Kami
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Sidebar / Filter Column -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Search Box -->
                <div class="bg-white dark:bg-dark-900 p-6 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft">
                    <h3 class="font-bold font-outfit text-slate-900 dark:text-white mb-4 text-sm uppercase tracking-wider">Cari Buku</h3>
                    <form action="{{ route('products') }}" method="GET" class="relative">
                        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Judul, penulis..." 
                               class="w-full bg-slate-50 dark:bg-dark-950 text-slate-800 dark:text-slate-200 text-xs px-4 py-3 rounded-xl border-none focus:ring-2 focus:ring-primary-500 outline-none">
                        <button type="submit" class="absolute right-3 top-3.5 text-slate-400 hover:text-primary-600">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </button>
                    </form>
                </div>

                <!-- Categories -->
                <div class="bg-white dark:bg-dark-900 p-6 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft">
                    <h3 class="font-bold font-outfit text-slate-900 dark:text-white mb-4 text-sm uppercase tracking-wider">Kategori</h3>
                    <div class="space-y-2">
                        <a href="{{ route('products') }}" 
                           class="block px-3 py-2 rounded-xl text-xs font-semibold {{ !request('kategori') ? 'bg-primary-50 text-primary-600 dark:bg-primary-950/40 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                            Semua Kategori
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('products', ['kategori' => $cat->slug, 'cari' => request('cari')]) }}" 
                               class="block px-3 py-2 rounded-xl text-xs font-semibold {{ request('kategori') === $cat->slug ? 'bg-primary-50 text-primary-600 dark:bg-primary-950/40 dark:text-primary-400' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Books Grid Column -->
            <div class="lg:col-span-9 space-y-8">
                @if($products->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        @foreach($products as $product)
                        <div class="group bg-white dark:bg-dark-900 rounded-3xl border border-slate-100 dark:border-dark-800 overflow-hidden shadow-soft hover:shadow-premium hover:-translate-y-1 transform transition-all duration-300 flex flex-col h-full">
                            <!-- Cover container -->
                            <div class="aspect-[3/4] bg-slate-50 dark:bg-dark-950 p-4 relative overflow-hidden flex items-center justify-center">
                                @if($product->cover_image)
                                    <img src="{{ asset('storage/' . $product->cover_image) }}" alt="{{ $product->title }}" class="h-4/5 object-contain rounded-lg shadow-md group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="h-4/5 w-3/4 rounded-lg bg-gradient-to-br from-primary-600 to-indigo-800 p-4 flex flex-col justify-between text-white shadow-md relative overflow-hidden">
                                        <div class="absolute -right-8 -top-8 w-16 h-16 bg-white/10 rounded-full"></div>
                                        <div class="text-[8px] uppercase font-bold tracking-widest text-secondary-300">{{ $product->category->name ?? 'Buku' }}</div>
                                        <div class="font-extrabold font-outfit text-xs leading-snug text-slate-100">{{ $product->title }}</div>
                                        <div class="text-[8px] text-slate-200">{{ $product->author }}</div>
                                    </div>
                                @endif
                                <span class="absolute top-4 left-4 bg-slate-900/80 backdrop-blur-md text-white text-[10px] font-bold px-3 py-1 rounded-full">
                                    {{ $product->category->name ?? 'Buku' }}
                                </span>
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
                                    <div class="flex items-baseline space-x-2">
                                        @if($product->sale_price)
                                            <span class="text-lg font-extrabold text-primary-600 dark:text-primary-400">Rp {{ number_format($product->sale_price, 0, ',', '.') }}</span>
                                            <span class="text-xs text-slate-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-lg font-extrabold text-slate-900 dark:text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        @endif
                                    </div>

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

                    <!-- Pagination -->
                    <div class="pt-8">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="bg-white dark:bg-dark-900 p-12 rounded-3xl border border-slate-100 dark:border-dark-800 text-center shadow-soft">
                        <i class="fa-solid fa-book text-4xl text-slate-300 dark:text-slate-700 mb-4 block"></i>
                        <p class="text-slate-500">Buku tidak ditemukan.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>
</section>
@endsection
