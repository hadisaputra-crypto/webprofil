<!-- Floating WhatsApp Widget -->
<div x-data="{ open: false }" class="fixed bottom-6 right-6 z-40 flex flex-col items-end space-y-4">
    <!-- Mini Chat Box -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 translate-y-10 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200 transform"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-10 scale-95"
         x-cloak
         class="w-80 md:w-96 rounded-3xl shadow-2xl bg-white dark:bg-dark-900 border border-slate-100 dark:border-dark-800 overflow-hidden">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-emerald-500 to-teal-600 p-6 text-white flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="relative">
                    <img src="https://ui-avatars.com/api/?name=Customer+Support&background=047857&color=fff" alt="CS Avatar" class="w-10 h-10 rounded-full border-2 border-white/20">
                    <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 border-2 border-white rounded-full"></span>
                </div>
                <div>
                    <h4 class="font-bold text-sm font-outfit">Support NasMedia</h4>
                    <p class="text-xs text-white/80">Online • Balas dalam beberapa menit</p>
                </div>
            </div>
            <button @click="open = false" class="text-white hover:text-slate-100">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Body -->
        <div class="p-6 bg-slate-50 dark:bg-dark-950 space-y-4">
            <div class="bg-white dark:bg-dark-900 p-4 rounded-2xl rounded-tl-none shadow-soft text-sm text-slate-700 dark:text-slate-300">
                Halo! 👋 Ada yang bisa kami bantu hari ini? 
                Silakan tanyakan seputar penerbitan, cetak naskah, atau harga promo buku!
            </div>
        </div>

        <!-- Footer / Send Button -->
        <div class="p-4 bg-white dark:bg-dark-900 border-t border-slate-100 dark:border-dark-800">
            <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '6281234567890') }}?text=Halo%20NasMedia%2C%20saya%20tertarik%20untuk%20menerbitkan%20buku%20%2F%20bertanya%20seputar%20layanan%20Anda." 
               target="_blank" 
               class="w-full flex items-center justify-center space-x-2 py-3 px-4 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-sm transition-all duration-300 shadow-lg shadow-emerald-500/20">
                <i class="fa-brands fa-whatsapp text-lg"></i>
                <span>Mulai Chat WhatsApp</span>
            </a>
        </div>
    </div>

    <!-- Trigger Button -->
    <div class="flex items-center space-x-2">
        <!-- Speech Bubble Hint -->
        <span x-show="!open" 
              x-transition 
              class="hidden md:inline-block px-4 py-2 bg-white dark:bg-dark-900 text-slate-700 dark:text-slate-200 text-xs font-semibold rounded-full shadow-soft border border-slate-100 dark:border-dark-800">
            Butuh Bantuan? Hubungi Kami!
        </span>
        <button @click="open = !open" 
                class="w-14 h-14 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center shadow-lg hover:shadow-xl transition-all duration-300 animate-bounce cursor-pointer relative z-50">
            <i class="fa-brands fa-whatsapp text-2xl" x-show="!open"></i>
            <i class="fa-solid fa-xmark text-2xl" x-show="open" x-cloak></i>
            <!-- Active Notification Dot -->
            <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 border-2 border-white rounded-full"></span>
        </button>
    </div>
</div>
