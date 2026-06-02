<x-layouts.app title="Mitra Universitas">
    <!-- Breadcrumb -->
    <div class="bg-indigo-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center text-sm text-indigo-100">
                <a href="/" class="hover:text-white transition">Beranda</a>
                <svg class="mx-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-white font-medium">Mitra Universitas</span>
            </nav>
        </div>
    </div>

    <!-- Page Header -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl">Mitra Universitas</h1>
            <p class="mt-4 text-lg text-gray-500 max-w-2xl mx-auto">
                Universitas-universitas mitra kerja sama SMAK Santa Maria Malang
            </p>
            <div class="mt-6 flex justify-center">
                <div class="h-1 w-20 bg-indigo-500 rounded-full"></div>
            </div>
        </div>

        @if($partners && $partners->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                @foreach($partners as $partner)
                    <a
                        href="{{ $partner->website_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col items-center justify-center hover:shadow-md hover:border-indigo-200 transition-all duration-200"
                    >
                        @php $logo = $partner->getFirstMediaUrl('logo'); @endphp
                        @if($logo)
                            <img
                                src="{{ $logo }}"
                                alt="{{ $partner->name }}"
                                class="h-20 w-auto object-contain mb-4 transition duration-200 group-hover:scale-105"
                            >
                        @else
                            <div class="h-20 w-20 rounded-full bg-gradient-to-br from-indigo-50 to-purple-50 flex items-center justify-center mb-4">
                                <span class="text-2xl font-bold text-indigo-300">
                                    {{ substr($partner->name, 0, 2) }}
                                </span>
                            </div>
                        @endif
                        <h3 class="text-sm font-semibold text-gray-700 text-center group-hover:text-indigo-600 transition">
                            {{ $partner->name }}
                        </h3>
                        <div class="mt-2 inline-flex items-center text-xs text-gray-400 group-hover:text-indigo-500 transition">
                            <span>Kunjungi</span>
                            <svg class="ml-1 h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 py-16 px-8">
                <div class="text-center max-w-md mx-auto">
                    <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <h2 class="mt-6 text-xl font-semibold text-gray-900">Belum Ada Mitra</h2>
                    <p class="mt-3 text-gray-500">
                        Daftar mitra universitas belum tersedia. Silakan kembali lagi nanti.
                    </p>
                </div>
            </div>
        @endif
    </div>
</x-layouts.app>
