<x-layouts.app title="Galeri Kegiatan">
    <!-- Breadcrumb -->
    <div class="bg-indigo-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center text-sm text-indigo-100">
                <a href="/" class="hover:text-white transition">Beranda</a>
                <svg class="mx-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-white font-medium">Galeri Kegiatan</span>
            </nav>
        </div>
    </div>

    <!-- Page Header -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl">Galeri Kegiatan</h1>
            <p class="mt-4 text-lg text-gray-500 max-w-2xl mx-auto">
                Dokumentasi kegiatan dan momen berharga SMAK Santa Maria Malang
            </p>
            <div class="mt-6 flex justify-center">
                <div class="h-1 w-20 bg-indigo-500 rounded-full"></div>
            </div>
        </div>

        @if($posts && $posts->count() > 0)
            <!-- Gallery Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach($posts as $post)
                    @php
                        $firstImage = $post->getFirstMediaUrl('images');
                        $images = $post->getMedia('images');
                        $imageCount = $images ? $images->count() : 0;
                    @endphp
                    <div class="group relative overflow-hidden rounded-xl shadow-sm bg-gray-100 aspect-square">
                        @if($firstImage)
                            <a href="{{ $firstImage }}" target="_blank" rel="noopener noreferrer" class="block w-full h-full">
                                <img
                                    src="{{ $firstImage }}"
                                    alt="{{ $post->title }}"
                                    class="w-full h-full object-cover transition duration-300 group-hover:scale-110"
                                >
                                <!-- Dark overlay on hover -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                                <!-- Image count badge -->
                                @if($imageCount > 1)
                                    <div class="absolute top-3 right-3 bg-black/60 text-white text-xs font-medium px-2.5 py-1 rounded-full">
                                        +{{ $imageCount - 1 }}
                                    </div>
                                @endif

                                <!-- Title overlay at bottom -->
                                <div class="absolute bottom-0 left-0 right-0 p-4 translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                    <h3 class="text-sm font-semibold text-white drop-shadow-lg line-clamp-2">
                                        {{ $post->title }}
                                    </h3>
                                </div>
                            </a>
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-indigo-50 to-purple-50 flex items-center justify-center">
                                <svg class="h-12 w-12 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $posts->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 py-16 px-8">
                <div class="text-center max-w-md mx-auto">
                    <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <h2 class="mt-6 text-xl font-semibold text-gray-900">Belum Ada Galeri</h2>
                    <p class="mt-3 text-gray-500">
                        Belum ada galeri kegiatan yang dipublikasikan. Silakan kembali lagi nanti.
                    </p>
                </div>
            </div>
        @endif
    </div>
</x-layouts.app>
