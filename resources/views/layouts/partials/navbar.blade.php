<nav x-data="{ mobileMenuOpen: false }" class="fixed top-0 inset-x-0 z-50 glass-nav transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo Section -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    @php $siteLogo = \App\Models\Setting::get('logo'); @endphp
                    @if($siteLogo)
                        <img src="{{ asset('storage/' . $siteLogo) }}" alt="Logo" class="h-10 w-auto">
                    @else
                        <span class="text-2xl font-extrabold font-outfit tracking-wider text-primary-600 dark:text-primary-400">
                            Nas<span class="text-secondary-500">Media</span>
                        </span>
                    @endif
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center space-x-1">
                <a href="{{ route('home') }}" class="px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('home') ? 'bg-primary-50 text-primary-600 dark:bg-primary-950/40 dark:text-primary-400' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' }}">Home</a>

                <!-- Dropdown: Tentang -->
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open" class="flex items-center space-x-1 px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 transition-all">
                        <span>Tentang</span>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="{'rotate-180': open}"></i>
                    </button>
                    <div x-show="open" x-transition x-cloak class="absolute left-0 mt-2 w-48 rounded-2xl shadow-premium bg-white dark:bg-dark-900 border border-slate-100 dark:border-dark-800 py-2">
                        <a href="{{ route('profile') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800 transition-all">Profil</a>
                        <a href="{{ route('testimonials') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800 transition-all">Testimoni</a>
                        <a href="{{ route('contact') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800 transition-all">Kontak</a>
                    </div>
                </div>

                <a href="{{ route('services') }}" class="px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('services*') ? 'bg-primary-50 text-primary-600 dark:bg-primary-950/40 dark:text-primary-400' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' }}">Layanan</a>

                <!-- Dropdown: Katalog -->
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open" class="flex items-center space-x-1 px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 transition-all">
                        <span>Katalog</span>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="{'rotate-180': open}"></i>
                    </button>
                    <div x-show="open" x-transition x-cloak class="absolute left-0 mt-2 w-48 rounded-2xl shadow-premium bg-white dark:bg-dark-900 border border-slate-100 dark:border-dark-800 py-2">
                        <a href="{{ route('products') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800 transition-all">Produk Buku</a>
                        <a href="{{ route('promos') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800 transition-all">Promo</a>
                    </div>
                </div>

                <a href="{{ route('articles') }}" class="px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('articles*') ? 'bg-primary-50 text-primary-600 dark:bg-primary-950/40 dark:text-primary-400' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' }}">Artikel</a>

                <!-- Dropdown: Halaman -->
                @php
                    $staticPages = \App\Models\Page::active()->orderBy('order')->get();
                    $externalLinks = \App\Models\ExternalLink::active()->orderBy('order')->get();
                @endphp
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open" class="flex items-center space-x-1 px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 transition-all">
                        <span>Panduan</span>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="{'rotate-180': open}"></i>
                    </button>
                    <div x-show="open" x-transition x-cloak class="absolute left-0 mt-2 w-56 rounded-2xl shadow-premium bg-white dark:bg-dark-900 border border-slate-100 dark:border-dark-800 py-2">
                        @foreach($staticPages as $sp)
                            <a href="{{ route('page.show', $sp->slug) }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800 transition-all">{{ $sp->title }}</a>
                        @endforeach
                        <a href="{{ route('cara-pemesanan') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800 transition-all">Cara Pemesanan</a>
                    </div>
                </div>

                <!-- Dropdown: Lainnya -->
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open" class="flex items-center space-x-1 px-3 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 transition-all">
                        <span>Lainnya</span>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200" :class="{'rotate-180': open}"></i>
                    </button>
                    <div x-show="open" x-transition x-cloak class="absolute left-0 mt-2 w-56 rounded-2xl shadow-premium bg-white dark:bg-dark-900 border border-slate-100 dark:border-dark-800 py-2">
                        <a href="{{ route('applications') }}" class="flex items-center space-x-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800 transition-all">
                            <i class="fa-solid fa-mobile-screen text-primary-500 w-4 text-center"></i>
                            <span>Aplikasi</span>
                        </a>
                        @if(count($externalLinks) > 0)
                            <hr class="mx-3 my-1 border-slate-100 dark:border-dark-800">
                            @foreach($externalLinks as $el)
                                <a href="{{ $el->url }}" target="{{ $el->target }}" class="flex items-center space-x-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800 transition-all">
                                    @if($el->icon)
                                        <i class="{{ $el->icon }} text-primary-500 w-4 text-center"></i>
                                    @else
                                        <i class="fa-solid fa-link text-primary-500 w-4 text-center"></i>
                                    @endif
                                    <span>{{ $el->title }}</span>
                                </a>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <!-- Action Buttons / Theme Toggle -->
            <div class="hidden lg:flex items-center space-x-3">
                <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" class="p-3 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 transition-all">
                    <i class="fa-solid fa-moon text-lg block dark:hidden"></i>
                    <i class="fa-solid fa-sun text-lg hidden dark:block"></i>
                </button>
                <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '6281234567890') }}" target="_blank" class="flex items-center space-x-2 px-5 py-3 rounded-xl bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-bold shadow-premium hover:shadow-premium-hover transition-all">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    <span>Tanya Naskah</span>
                </a>
            </div>

            <!-- Mobile Menu Toggle Button -->
            <div class="flex lg:hidden items-center space-x-2">
                <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" class="p-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 transition-all">
                    <i class="fa-solid fa-moon text-md block dark:hidden"></i>
                    <i class="fa-solid fa-sun text-md hidden dark:block"></i>
                </button>
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 transition-all">
                    <i class="fa-solid fa-bars text-xl" x-show="!mobileMenuOpen"></i>
                    <i class="fa-solid fa-xmark text-xl" x-show="mobileMenuOpen" x-cloak></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="mobileMenuOpen" x-transition x-cloak class="lg:hidden bg-white dark:bg-dark-900 border-t border-slate-100 dark:border-dark-800 px-4 pt-4 pb-6 space-y-2 shadow-lg">
        <a href="{{ route('home') }}" class="block px-4 py-3 rounded-xl text-base font-semibold hover:bg-slate-50 dark:hover:bg-slate-800">Home</a>

        <div x-data="{ open: false }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-base font-semibold hover:bg-slate-50 dark:hover:bg-slate-800">
                <span>Tentang</span>
                <i class="fa-solid fa-chevron-down text-sm transition-transform" :class="{'rotate-180': open}"></i>
            </button>
            <div x-show="open" x-cloak class="pl-6 space-y-1">
                <a href="{{ route('profile') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Profil</a>
                <a href="{{ route('testimonials') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Testimoni</a>
                <a href="{{ route('contact') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Kontak</a>
            </div>
        </div>

        <a href="{{ route('services') }}" class="block px-4 py-3 rounded-xl text-base font-semibold hover:bg-slate-50 dark:hover:bg-slate-800">Layanan</a>

        <div x-data="{ open: false }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-base font-semibold hover:bg-slate-50 dark:hover:bg-slate-800">
                <span>Katalog</span>
                <i class="fa-solid fa-chevron-down text-sm transition-transform" :class="{'rotate-180': open}"></i>
            </button>
            <div x-show="open" x-cloak class="pl-6 space-y-1">
                <a href="{{ route('products') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Produk Buku</a>
                <a href="{{ route('promos') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Promo</a>
            </div>
        </div>

        <a href="{{ route('articles') }}" class="block px-4 py-3 rounded-xl text-base font-semibold hover:bg-slate-50 dark:hover:bg-slate-800">Artikel</a>

        <div x-data="{ open: false }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-base font-semibold hover:bg-slate-50 dark:hover:bg-slate-800">
                <span>Panduan</span>
                <i class="fa-solid fa-chevron-down text-sm transition-transform" :class="{'rotate-180': open}"></i>
            </button>
            <div x-show="open" x-cloak class="pl-6 space-y-1">
                @foreach($staticPages as $sp)
                    <a href="{{ route('page.show', $sp->slug) }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">{{ $sp->title }}</a>
                @endforeach
                <a href="{{ route('cara-pemesanan') }}" class="block px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">Cara Pemesanan</a>
            </div>
        </div>

        <div x-data="{ open: false }" class="space-y-1">
            <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-base font-semibold hover:bg-slate-50 dark:hover:bg-slate-800">
                <span>Lainnya</span>
                <i class="fa-solid fa-chevron-down text-sm transition-transform" :class="{'rotate-180': open}"></i>
            </button>
            <div x-show="open" x-cloak class="pl-6 space-y-1">
                <a href="{{ route('applications') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">
                    <i class="fa-solid fa-mobile-screen text-primary-500 w-4"></i>
                    <span>Aplikasi</span>
                </a>
                @if(count($externalLinks) > 0)
                    <hr class="mx-3 my-1 border-slate-100 dark:border-dark-800">
                    @foreach($externalLinks as $el)
                        <a href="{{ $el->url }}" target="{{ $el->target }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-slate-50 dark:hover:bg-slate-800">
                            @if($el->icon)
                                <i class="{{ $el->icon }} text-primary-500 w-4 text-center"></i>
                            @else
                                <i class="fa-solid fa-link text-primary-500 w-4 text-center"></i>
                            @endif
                            <span>{{ $el->title }}</span>
                        </a>
                    @endforeach
                @endif
            </div>
        </div>

        <!-- Mobile CTA Button -->
        <div class="pt-4">
            <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '6281234567890') }}" target="_blank" class="w-full flex items-center justify-center space-x-2 py-3 rounded-xl bg-gradient-to-r from-primary-600 to-primary-700 text-white font-bold shadow-premium">
                <i class="fa-brands fa-whatsapp text-lg"></i>
                <span>Tanya Naskah</span>
            </a>
        </div>
    </div>
</nav>
