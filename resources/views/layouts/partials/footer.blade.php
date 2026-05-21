<footer class="bg-slate-900 text-slate-400 pt-16 pb-8 dark:bg-dark-950 dark:border-t dark:border-dark-900 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            <!-- Company profile and brand -->
            <div class="space-y-6">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    @php $siteLogo = \App\Models\Setting::get('logo'); @endphp
                    @if($siteLogo)
                        <img src="{{ asset('storage/' . $siteLogo) }}" alt="Logo" class="h-12 w-auto brightness-0 invert">
                    @else
                        <span class="text-3xl font-extrabold font-outfit tracking-wider text-white">
                            Nas<span class="text-secondary-500">Media</span>
                        </span>
                    @endif
                </a>
                <p class="text-sm leading-relaxed text-slate-400">
                    {{ \App\Models\Setting::get('site_description', 'NasMedia adalah penerbit buku profesional terpercaya yang berkomitmen tinggi memajukan literasi di Indonesia dengan kualitas premium.') }}
                </p>
                <!-- Social media icons -->
                <div class="flex items-center space-x-4">
                    <a href="{{ \App\Models\Setting::get('instagram', '#') }}" target="_blank" class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-primary-600 text-white flex items-center justify-center transition-all duration-300">
                        <i class="fa-brands fa-instagram text-lg"></i>
                    </a>
                    <a href="{{ \App\Models\Setting::get('facebook', '#') }}" target="_blank" class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-primary-600 text-white flex items-center justify-center transition-all duration-300">
                        <i class="fa-brands fa-facebook-f text-lg"></i>
                    </a>
                    <a href="{{ \App\Models\Setting::get('youtube', '#') }}" target="_blank" class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-primary-600 text-white flex items-center justify-center transition-all duration-300">
                        <i class="fa-brands fa-youtube text-lg"></i>
                    </a>
                    <a href="{{ \App\Models\Setting::get('tiktok', '#') }}" target="_blank" class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-primary-600 text-white flex items-center justify-center transition-all duration-300">
                        <i class="fa-brands fa-tiktok text-lg"></i>
                    </a>
                </div>
            </div>

            <!-- Services Quick links -->
            <div>
                <h3 class="text-white font-bold font-outfit text-lg mb-6">Layanan Kami</h3>
                <ul class="space-y-3.5">
                    @php
                        $footerServices = \App\Models\Service::active()->orderBy('order')->take(5)->get();
                    @endphp
                    @foreach($footerServices as $fs)
                        <li>
                            <a href="{{ route('service.show', $fs->slug) }}" class="text-sm text-slate-400 hover:text-white hover:underline transition-all">{{ $fs->title }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Static Pages Quick links -->
            <div>
                <h3 class="text-white font-bold font-outfit text-lg mb-6">Halaman Penting</h3>
                <ul class="space-y-3.5">
                    <li>
                        <a href="{{ route('profile') }}" class="text-sm text-slate-400 hover:text-white hover:underline transition-all">Profil Penerbit</a>
                    </li>
                    <li>
                        <a href="{{ route('cara-pemesanan') }}" class="text-sm text-slate-400 hover:text-white hover:underline transition-all">Cara Pemesanan</a>
                    </li>
                    @php
                        $footerPages = \App\Models\Page::active()->orderBy('order')->get();
                    @endphp
                    @foreach($footerPages as $fp)
                        <li>
                            <a href="{{ route('page.show', $fp->slug) }}" class="text-sm text-slate-400 hover:text-white hover:underline transition-all">{{ $fp->title }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- External Links -->
            @php
                $footerExternalLinks = \App\Models\ExternalLink::active()->orderBy('order')->get();
            @endphp
            @if(count($footerExternalLinks) > 0)
            <div>
                <h3 class="text-white font-bold font-outfit text-lg mb-6">Tautan Eksternal</h3>
                <ul class="space-y-3.5">
                    @foreach($footerExternalLinks as $fel)
                        <li>
                            <a href="{{ $fel->url }}" target="{{ $fel->target }}" class="flex items-center space-x-2 text-sm text-slate-400 hover:text-white hover:underline transition-all">
                                @if($fel->icon)
                                    <i class="{{ $fel->icon }} w-4 text-center text-primary-500"></i>
                                @else
                                    <i class="fa-solid fa-link w-4 text-center text-primary-500"></i>
                                @endif
                                <span>{{ $fel->title }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Contact and location -->
            <div>
                <h3 class="text-white font-bold font-outfit text-lg mb-6">Hubungi Kami</h3>
                <ul class="space-y-4">
                    <li class="flex items-start space-x-3 text-sm">
                        <i class="fa-solid fa-map-location-dot mt-1 text-primary-500"></i>
                        <span>{{ \App\Models\Setting::get('address', 'Jl. Penerbitan No. 123, Jakarta Selatan, DKI Jakarta 12345') }}</span>
                    </li>
                    <li class="flex items-center space-x-3 text-sm">
                        <i class="fa-solid fa-envelope text-primary-500"></i>
                        <span>{{ \App\Models\Setting::get('email', 'info@nasmedia.id') }}</span>
                    </li>
                    <li class="flex items-center space-x-3 text-sm">
                        <i class="fa-solid fa-phone text-primary-500"></i>
                        <span>{{ \App\Models\Setting::get('phone', '(021) 1234-5678') }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="border-slate-800 my-12" />

        <!-- Copyright -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-xs text-slate-500">&copy; {{ date('Y') }} NasMedia Publishing. Hak Cipta Dilindungi Undang-Undang.</p>
            <div class="flex space-x-6 text-xs text-slate-500">
                <a href="#" class="hover:text-slate-300">Kebijakan Privasi</a>
                <a href="#" class="hover:text-slate-300">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>
