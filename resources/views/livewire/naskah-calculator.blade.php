<div class="bg-white dark:bg-dark-900 rounded-3xl border border-slate-100 dark:border-dark-800 shadow-soft p-6 md:p-8 space-y-6">
    <div class="space-y-2">
        <h3 class="font-bold font-outfit text-slate-900 dark:text-white text-lg">Kalkulator Biaya Cetak</h3>
        <p class="text-xs text-slate-400">Simulasikan estimasi biaya cetak naskah Anda.</p>
    </div>

    <div class="space-y-5">
        <div>
            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block">Jumlah Halaman</label>
            <input type="range" wire:model.live="jumlahHalaman" min="50" max="1000" step="10"
                   class="w-full accent-primary-600">
            <span class="text-sm font-semibold text-primary-600 dark:text-primary-400">{{ $jumlahHalaman }} halaman</span>
        </div>

        <div>
            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block">Jenis Kertas</label>
            <select wire:model.live="jenisKertas"
                    class="w-full bg-slate-50 dark:bg-dark-950 text-slate-800 dark:text-slate-200 text-sm px-4 py-3 rounded-xl border-none focus:ring-2 focus:ring-primary-500 outline-none">
                <option value="bookpaper">Bookpaper (BW)</option>
                <option value="hvs">HVS (BW)</option>
                <option value="artpaper">Art Paper (Warna)</option>
            </select>
        </div>

        <div class="flex items-center justify-between">
            <label class="text-sm font-semibold text-slate-600 dark:text-slate-300">Soft Cover</label>
            <input type="checkbox" wire:model.live="coverSoft" class="rounded accent-primary-600">
        </div>

        <div class="flex items-center justify-between">
            <label class="text-sm font-semibold text-slate-600 dark:text-slate-300">Cetak Full Color</label>
            <input type="checkbox" wire:model.live="fullColor" class="rounded accent-primary-600">
        </div>

        <div>
            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 block">Jumlah Eksemplar</label>
            <input type="range" wire:model.live="jumlahEksemplar" min="1" max="100"
                   class="w-full accent-primary-600">
            <span class="text-sm font-semibold text-primary-600 dark:text-primary-400">{{ $jumlahEksemplar }} eksemplar</span>
        </div>
    </div>

    <div class="bg-gradient-to-r from-primary-600 to-primary-700 rounded-2xl p-5 text-white space-y-1">
        <p class="text-xs text-white/70 uppercase font-bold tracking-wider">Estimasi Biaya</p>
        <p class="text-3xl font-extrabold font-outfit">Rp {{ number_format($estimasiBiaya, 0, ',', '.') }}</p>
        <p class="text-xs text-white/60">Estimasi ini belum termasuk biaya layout, editing, dan ISBN.</p>
    </div>

    <div class="pt-1">
        <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '6281234567890') }}?text=Halo%20NasMedia%2C%20saya%20ingin%20konsultasi%20biaya%20cetak%20naskah%20saya." target="_blank"
           class="w-full flex items-center justify-center space-x-2 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-sm transition-all">
            <i class="fa-brands fa-whatsapp"></i>
            <span>Konsultasi via WhatsApp</span>
        </a>
    </div>
</div>
