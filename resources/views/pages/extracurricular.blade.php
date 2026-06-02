<x-layouts.app title="Ekstrakurikuler">
    <!-- Breadcrumb -->
    <div class="bg-indigo-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center text-sm text-indigo-100">
                <a href="/" class="hover:text-white transition">Beranda</a>
                <svg class="mx-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-white font-medium">Ekstrakurikuler</span>
            </nav>
        </div>
    </div>

    <!-- Page Header -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl">Ekstrakurikuler</h1>
            <p class="mt-4 text-lg text-gray-500 max-w-2xl mx-auto">
                Kegiatan pengembangan bakat dan minat siswa SMAK Santa Maria Malang
            </p>
            <div class="mt-6 flex justify-center">
                <div class="h-1 w-20 bg-indigo-500 rounded-full"></div>
            </div>
        </div>

        @if($post)
            <!-- Content -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-8 py-8">
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        {!! $post->body !!}
                    </div>
                </div>
            </div>

            <!-- Images Gallery -->
            @php $images = $post->getMedia('images'); @endphp
            @if($images && $images->count() > 0)
                <div class="mt-12">
                    <h2 class="text-2xl font-bold text-gray-900 mb-8">Dokumentasi Kegiatan</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($images as $image)
                            <div class="group relative overflow-hidden rounded-xl shadow-sm bg-gray-100">
                                <a href="{{ $image->getUrl() }}" target="_blank" rel="noopener noreferrer">
                                    <img
                                        src="{{ $image->getUrl() }}"
                                        alt="Dokumentasi Ekstrakurikuler"
                                        class="w-full h-64 object-cover transition duration-300 group-hover:scale-105"
                                    >
                                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 py-16 px-8">
                <div class="text-center max-w-md mx-auto">
                    <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    <h2 class="mt-6 text-xl font-semibold text-gray-900">Konten Belum Tersedia</h2>
                    <p class="mt-3 text-gray-500">
                        Informasi mengenai ekstrakurikuler sedang dalam proses penyusunan. Silakan kembali lagi nanti.
                    </p>
                </div>
            </div>
        @endif
    </div>
</x-layouts.app>
