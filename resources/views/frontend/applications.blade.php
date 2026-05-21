@extends('layouts.app')

@section('title', 'Unduh Aplikasi Kami - NasMedia Publishing')

@section('content')
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-20">
            <h1 class="text-3xl sm:text-5xl font-extrabold font-outfit text-slate-900 dark:text-white">
                Aplikasi Kami
            </h1>
            <p class="text-sm sm:text-base text-slate-500 uppercase tracking-widest font-bold text-primary-600 dark:text-primary-400">
                Akses Layanan Penerbitan Langsung dari Ponsel Anda
            </p>
        </div>

        <!-- Download interface card -->
        <div class="bg-gradient-to-r from-primary-900 via-primary-800 to-indigo-950 rounded-3xl p-10 md:p-16 max-w-5xl mx-auto relative overflow-hidden shadow-2xl border border-primary-800 flex flex-col lg:flex-row items-center justify-between gap-12 text-left">
            <div class="absolute -right-24 -bottom-24 w-96 h-96 bg-secondary-500/10 rounded-full blur-3xl"></div>
            
            <div class="space-y-6 relative z-10 max-w-xl">
                <span class="inline-block bg-secondary-500 text-slate-900 text-xs font-extrabold px-4 py-2 rounded-full tracking-wider uppercase">
                    MOBILE APP
                </span>
                <h3 class="text-3xl sm:text-4xl font-extrabold font-outfit text-white leading-tight">
                    Aplikasi Seluler NasMedia Mobile
                </h3>
                <p class="text-sm text-slate-300 leading-relaxed">
                    Pantau status naskah Anda, ajukan ISBN baru, pesan buku cetak pod langsung, dan baca e-book terbitan kami dengan mudah kapan saja di mana saja.
                </p>
                
                <div class="flex flex-wrap gap-4 pt-4">
                    <!-- Google Play -->
                    <a href="#" class="bg-white/10 hover:bg-white/20 border border-white/20 px-6 py-3.5 rounded-2xl flex items-center space-x-3 text-white transition-all shadow-md">
                        <i class="fa-brands fa-google-play text-2xl text-secondary-400"></i>
                        <div class="text-left">
                            <span class="block text-[10px] text-slate-400 uppercase">GET IT ON</span>
                            <span class="block text-sm font-bold font-outfit">Google Play</span>
                        </div>
                    </a>
                    <!-- Apple Store -->
                    <a href="#" class="bg-white/10 hover:bg-white/20 border border-white/20 px-6 py-3.5 rounded-2xl flex items-center space-x-3 text-white transition-all shadow-md">
                        <i class="fa-brands fa-apple text-2xl text-secondary-400"></i>
                        <div class="text-left">
                            <span class="block text-[10px] text-slate-400 uppercase">DOWNLOAD ON THE</span>
                            <span class="block text-sm font-bold font-outfit">App Store</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Mobile mockup graphic -->
            <div class="relative z-10 w-64 h-96 bg-slate-800 dark:bg-dark-900 rounded-[40px] border-[8px] border-slate-950 shadow-2xl overflow-hidden flex flex-col justify-between p-4 flex-shrink-0">
                <!-- Phone top bar -->
                <div class="w-24 h-4 bg-slate-950 rounded-full mx-auto mb-4"></div>
                
                <!-- Mock Content -->
                <div class="flex-grow flex flex-col justify-center items-center text-center space-y-4 text-white">
                    <span class="text-3xl font-extrabold font-outfit tracking-wider text-primary-400">
                        Nas<span class="text-secondary-500">Media</span>
                    </span>
                    <p class="text-[10px] text-slate-400 uppercase font-bold tracking-widest">Aplikasi Penerbitan</p>
                    <i class="fa-solid fa-cloud-arrow-up text-3xl text-primary-500 animate-bounce"></i>
                </div>

                <!-- Bottom home indicator -->
                <div class="w-28 h-1.5 bg-slate-950 rounded-full mx-auto mt-4"></div>
            </div>
        </div>

    </div>
</section>
@endsection
