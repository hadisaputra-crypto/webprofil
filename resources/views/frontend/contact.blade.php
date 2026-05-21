@extends('layouts.app')

@section('title', 'Hubungi Kami - NasMedia Publishing')

@section('content')
<section class="py-20 bg-slate-50 dark:bg-dark-950 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto space-y-4 mb-20">
            <h1 class="text-3xl sm:text-5xl font-extrabold font-outfit text-slate-900 dark:text-white">
                Hubungi Kami
            </h1>
            <p class="text-sm sm:text-base text-slate-500 uppercase tracking-widest font-bold text-primary-600 dark:text-primary-400">
                Punya Pertanyaan? Silakan Kirim Pesan Langsung
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start max-w-6xl mx-auto">
            <!-- Contact info card -->
            <div class="lg:col-span-5 bg-white dark:bg-dark-900 p-8 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft space-y-8 text-left">
                <h3 class="font-extrabold font-outfit text-slate-900 dark:text-white text-xl">Informasi Kontak</h3>
                
                <div class="space-y-6">
                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 rounded-xl bg-primary-100 dark:bg-primary-950/60 text-primary-600 dark:text-primary-400 flex items-center justify-center flex-shrink-0 shadow-sm">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 dark:text-white text-sm">Alamat Kantor</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">{{ \App\Models\Setting::get('address', 'Jl. Penerbitan No. 123, Jakarta Selatan, DKI Jakarta 12345') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 rounded-xl bg-primary-100 dark:bg-primary-950/60 text-primary-600 dark:text-primary-400 flex items-center justify-center flex-shrink-0 shadow-sm">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 dark:text-white text-sm">Alamat Email</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">{{ \App\Models\Setting::get('email', 'info@nasmedia.id') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="w-10 h-10 rounded-xl bg-primary-100 dark:bg-primary-950/60 text-primary-600 dark:text-primary-400 flex items-center justify-center flex-shrink-0 shadow-sm">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-900 dark:text-white text-sm">Nomor Telepon</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 leading-relaxed">{{ \App\Models\Setting::get('phone', '(021) 1234-5678') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Google Maps dynamic mock iframe -->
                <div class="h-48 w-full rounded-2xl bg-slate-100 dark:bg-dark-950 overflow-hidden relative shadow-inner">
                    <div class="absolute inset-0 bg-gradient-to-tr from-slate-200 to-slate-100 dark:from-dark-900 dark:to-dark-800 flex items-center justify-center text-slate-400 dark:text-slate-600">
                        <div class="text-center space-y-2">
                            <i class="fa-solid fa-map-pin text-3xl text-primary-500"></i>
                            <span class="block text-[10px] uppercase font-bold tracking-wider">Peta Google Map</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Message Form column -->
            <div class="lg:col-span-7 bg-white dark:bg-dark-900 p-8 md:p-10 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft">
                <h3 class="font-extrabold font-outfit text-slate-900 dark:text-white text-xl mb-6 text-left">Kirim Pesan</h3>
                
                <form action="#" method="POST" class="space-y-6 text-left" x-data="{ success: false }" @submit.prevent="success = true">
                    <div x-show="success" x-cloak class="p-4 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-600 dark:text-emerald-400 text-sm font-semibold rounded-2xl border border-emerald-100 dark:border-emerald-900/50">
                        Pesan Anda berhasil terkirim! Tim kami akan segera menghubungi Anda.
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</label>
                            <input type="text" required class="w-full bg-slate-50 dark:bg-dark-950 text-slate-800 dark:text-slate-200 text-xs px-4 py-3.5 rounded-xl border-none focus:ring-2 focus:ring-primary-500 outline-none">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Alamat Email</label>
                            <input type="email" required class="w-full bg-slate-50 dark:bg-dark-950 text-slate-800 dark:text-slate-200 text-xs px-4 py-3.5 rounded-xl border-none focus:ring-2 focus:ring-primary-500 outline-none">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Subjek</label>
                        <input type="text" required class="w-full bg-slate-50 dark:bg-dark-950 text-slate-800 dark:text-slate-200 text-xs px-4 py-3.5 rounded-xl border-none focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pesan Anda</label>
                        <textarea required rows="5" class="w-full bg-slate-50 dark:bg-dark-950 text-slate-800 dark:text-slate-200 text-xs p-4 rounded-xl border-none focus:ring-2 focus:ring-primary-500 outline-none"></textarea>
                    </div>

                    <button type="submit" class="w-full flex items-center justify-center space-x-2 py-4 rounded-2xl bg-primary-600 hover:bg-primary-700 text-white font-bold shadow-premium transition-all">
                        <i class="fa-solid fa-paper-plane text-sm"></i>
                        <span>Kirim Pesan Sekarang</span>
                    </button>
                </form>
            </div>
        </div>

    </div>
</section>
@endsection
