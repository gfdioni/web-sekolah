<nav x-data="{ mobileOpen: false }" class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-16 flex items-center justify-between">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-xl font-bold text-indigo-700 tracking-tight shrink-0">
                @if($homeSettings->school_logo)
                    <img src="{{ Storage::url($homeSettings->school_logo) }}"
                         alt="Logo SMAK Santa Maria"
                         class="h-8 w-auto rounded">
                @else
                    {{-- Catholic cross SVG icon (fallback) --}}
                    <svg class="w-6 h-6 text-indigo-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2v20" />
                        <path d="M2 12h20" />
                        <line x1="12" y1="6" x2="12" y2="18" stroke-width="3" />
                        <line x1="6" y1="12" x2="18" y2="12" stroke-width="3" />
                    </svg>
                    <span class="text-xl font-bold text-indigo-700 tracking-tight">SMAK Santa Maria</span>
                @endif
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden md:flex items-center space-x-1">
                <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">
                    Beranda
                </x-nav-link>

                {{-- Profil dropdown --}}
                <div x-data="{ open: false }" class="relative" @click.away="open = false">
                    <button
                        type="button"
                        @click="open = !open"
                        class="inline-flex items-center gap-1 px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-150
                            {{ request()->routeIs('profile.*') ? 'text-indigo-700 bg-indigo-50' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-50' }}"
                    >
                        Profil
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div
                        x-show="open"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute left-0 top-full pt-2 w-56"
                        @click="open = false"
                    >
                        <div class="bg-white rounded-xl shadow-lg ring-1 ring-black/5 border border-gray-100 py-1">
                            <a href="{{ route('profile.vision-mission') }}"
                               class="block px-4 py-2 text-sm {{ request()->routeIs('profile.vision-mission') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-700 hover:bg-gray-50 hover:text-indigo-600' }}">
                                Visi & Misi
                            </a>
                            <a href="{{ route('profile.extracurricular') }}"
                               class="block px-4 py-2 text-sm {{ request()->routeIs('profile.extracurricular') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-700 hover:bg-gray-50 hover:text-indigo-600' }}">
                                Ekstrakurikuler
                            </a>
                            <a href="{{ route('profile.boarding-house') }}"
                               class="block px-4 py-2 text-sm {{ request()->routeIs('profile.boarding-house') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-700 hover:bg-gray-50 hover:text-indigo-600' }}">
                                Asrama
                            </a>
                            <a href="{{ route('profile.university-partners') }}"
                               class="block px-4 py-2 text-sm {{ request()->routeIs('profile.university-partners') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-700 hover:bg-gray-50 hover:text-indigo-600' }}">
                                Mitra Universitas
                            </a>
                        </div>
                    </div>
                </div>

                <x-nav-link href="{{ route('news') }}" :active="request()->routeIs('news*')">
                    Berita
                </x-nav-link>

                <x-nav-link href="{{ route('gallery') }}" :active="request()->routeIs('gallery')">
                    Galeri
                </x-nav-link>

                <x-nav-link href="{{ route('contact') }}" :active="request()->routeIs('contact')">
                    Kontak
                </x-nav-link>
            </div>

            {{-- Right side: Auth actions + Mobile hamburger --}}
            <div class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->hasRole('super_admin'))
                        <a href="{{ route('filament.panel.pages.dashboard') }}"
                           class="hidden md:inline-flex items-center gap-1.5 text-xs bg-indigo-600 text-white font-semibold px-3 py-1.5 rounded-lg hover:bg-indigo-700 transition shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Admin
                        </a>
                    @endif
                @endauth

                {{-- Mobile hamburger button --}}
                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-gray-600 hover:text-indigo-600 hover:bg-gray-50 transition"
                    aria-label="Toggle navigation menu"
                >
                    <template x-if="!mobileOpen">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </template>
                    <template x-if="mobileOpen">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </template>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile navigation menu --}}
    <div
        x-show="mobileOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="md:hidden border-t border-gray-100 bg-white"
    >
        <div class="px-4 py-3 space-y-1">
            <a href="{{ route('home') }}"
               class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-50' }}">
                Beranda
            </a>

            {{-- Mobile Profil with nested accordion --}}
            <div x-data="{ open: {{ request()->routeIs('profile.*') ? 'true' : 'false' }} }">
                <button
                    type="button"
                    @click="open = !open"
                    class="flex items-center justify-between w-full px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('profile.*') ? 'text-indigo-700 bg-indigo-50' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-50' }}"
                >
                    Profil
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div x-show="open" class="ml-4 mt-1 space-y-1">
                    <a href="{{ route('profile.vision-mission') }}"
                       class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('profile.vision-mission') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-50' }}">
                        Visi & Misi
                    </a>
                    <a href="{{ route('profile.extracurricular') }}"
                       class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('profile.extracurricular') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-50' }}">
                        Ekstrakurikuler
                    </a>
                    <a href="{{ route('profile.boarding-house') }}"
                       class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('profile.boarding-house') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-50' }}">
                        Asrama
                    </a>
                    <a href="{{ route('profile.university-partners') }}"
                       class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('profile.university-partners') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-50' }}">
                        Mitra Universitas
                    </a>
                </div>
            </div>

            <a href="{{ route('news') }}"
               class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('news*') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-50' }}">
                Berita
            </a>

            <a href="{{ route('gallery') }}"
               class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('gallery') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-50' }}">
                Galeri
            </a>

            <a href="{{ route('contact') }}"
               class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('contact') ? 'text-indigo-700 bg-indigo-50 font-semibold' : 'text-gray-600 hover:text-indigo-600 hover:bg-gray-50' }}">
                Kontak
            </a>

            @auth
                @if(auth()->user()->hasRole('super_admin'))
                    <div class="pt-2 border-t border-gray-100">
                        <a href="{{ route('filament.panel.pages.dashboard') }}"
                           class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            </svg>
                            Panel Admin
                        </a>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</nav>
