<x-layouts.app title="Berita">
    <!-- Breadcrumb -->
    <div class="bg-indigo-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center text-sm text-indigo-100">
                <a href="/" class="hover:text-white transition">Beranda</a>
                <svg class="mx-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-white font-medium">Berita</span>
            </nav>
        </div>
    </div>

    <!-- Page Header -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl">Berita</h1>
            <p class="mt-4 text-lg text-gray-500 max-w-2xl mx-auto">
                Informasi dan kegiatan terbaru SMAK Santa Maria Malang
            </p>
            <div class="mt-6 flex justify-center">
                <div class="h-1 w-20 bg-indigo-500 rounded-full"></div>
            </div>
        </div>

        @if($posts && $posts->count() > 0)
            <!-- News Grid -->
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($posts as $post)
                    <a href="{{ route('news.detail', $post->slug) }}" class="group block">
                        <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col h-full hover:shadow-md transition-all duration-200">
                            <!-- Feature Image -->
                            @php $featureImage = $post->getFirstMediaUrl('feature_image'); @endphp
                            @if($featureImage)
                                <div class="relative overflow-hidden">
                                    <img
                                        src="{{ $featureImage }}"
                                        alt="{{ $post->title }}"
                                        class="h-52 w-full object-cover transition duration-300 group-hover:scale-105"
                                    >
                                </div>
                            @else
                                <div class="h-52 w-full bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                                    <svg class="h-14 w-14 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif

                            <div class="p-6 flex-1 flex flex-col">
                                <!-- Date -->
                                <div class="flex items-center text-xs text-gray-400 mb-3">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span>{{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}</span>
                                </div>

                                <!-- Title -->
                                <h3 class="text-lg font-bold text-gray-900 leading-snug group-hover:text-indigo-600 transition line-clamp-2">
                                    {{ $post->title }}
                                </h3>

                                <!-- Description -->
                                @if($post->short_description)
                                    <p class="mt-3 text-sm text-gray-500 line-clamp-3 flex-1">
                                        {{ $post->short_description }}
                                    </p>
                                @endif

                                <!-- Read More -->
                                <div class="mt-4 pt-4 border-t border-gray-50">
                                    <span class="text-sm font-semibold text-indigo-600 group-hover:text-indigo-500 transition inline-flex items-center">
                                        Baca Selengkapnya
                                        <svg class="ml-1.5 h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </article>
                    </a>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    <h2 class="mt-6 text-xl font-semibold text-gray-900">Belum Ada Berita</h2>
                    <p class="mt-3 text-gray-500">
                        Belum ada berita yang dipublikasikan. Silakan kembali lagi nanti.
                    </p>
                </div>
            </div>
        @endif
    </div>
</x-layouts.app>
