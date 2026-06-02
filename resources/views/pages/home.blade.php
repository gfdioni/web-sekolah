<x-layouts.app title="SMAK Santa Maria Malang">
    {{-- Hero Section --}}
    @php
        $hasUploadVideo = $settings->hero_video_type === 'upload' && $settings->hero_video_file;
        $hasYoutubeVideo = $settings->hero_video_type === 'youtube' && $settings->hero_video_youtube_url;
        $hasVideo = $hasUploadVideo || $hasYoutubeVideo;

        if ($hasYoutubeVideo) {
            preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/', $settings->hero_video_youtube_url, $matches);
            $videoId = $matches[1] ?? null;
        }
    @endphp

    <section class="relative min-h-screen flex items-center justify-center overflow-hidden">
        {{-- Background --}}
        @if ($hasVideo)
            @if ($hasUploadVideo)
                <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover">
                    <source src="{{ Storage::url($settings->hero_video_file) }}" type="video/mp4">
                </video>
            @elseif ($hasYoutubeVideo && $videoId)
                <iframe
                    src="https://www.youtube.com/embed/{{ $videoId }}?autoplay=1&mute=1&loop=1&playlist={{ $videoId }}&controls=0&rel=0&modestbranding=1&playsinline=1&showinfo=0"
                    class="absolute inset-0 w-full h-full"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                ></iframe>
            @endif
            <div class="absolute inset-0 bg-black/40"></div>
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-700 via-indigo-600 to-blue-500"></div>
        @endif

        {{-- Content --}}
        <div class="relative z-10 mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 text-center">
            @if ($settings->school_logo)
                <img src="{{ Storage::url($settings->school_logo) }}" class="h-16 w-auto mx-auto mb-6" alt="{{ $settings->welcome_title }}">
            @endif
            <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">
                {{ $settings->welcome_title }}
            </h1>
        </div>
    </section>

    {{-- Welcome Section --}}
    <section class="bg-white py-16 lg:py-20">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                {{ $settings->welcome_title }}
            </h2>
            <div class="mt-6 text-left [&>p]:mb-4 [&>p]:text-gray-600 [&>p]:leading-relaxed [&>ul]:list-disc [&>ul]:pl-6 [&>ul]:mb-4 [&>ul]:space-y-2 [&>h3]:text-xl [&>h3]:font-bold [&>h3]:text-gray-900 [&>h3]:mt-6 [&>h3]:mb-3">
                {!! $settings->welcome_content !!}
            </div>
        </div>
    </section>

    {{-- Latest News Section --}}
    <section class="bg-white py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-12">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Berita Terbaru</h2>
                    <p class="mt-2 text-gray-500">Informasi terkini seputar kegiatan SMAK Santa Maria Malang</p>
                </div>
                @if ($latestNews->count() > 0)
                    <a href="{{ route('news') }}" class="mt-4 sm:mt-0 inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-500 transition">
                        Lihat Semua Berita
                        <svg class="ml-1.5 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                @endif
            </div>

            @if ($latestNews->count() > 0)
                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($latestNews as $post)
                        <article class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-lg transition duration-200">
                            @if ($post->getFirstMediaUrl('feature_image'))
                                <img
                                    src="{{ $post->getFirstMediaUrl('feature_image') }}"
                                    alt="{{ $post->title }}"
                                    class="h-52 w-full object-cover group-hover:scale-105 transition duration-300"
                                >
                            @else
                                <div class="h-52 w-full bg-gradient-to-br from-indigo-100 to-blue-50 flex items-center justify-center">
                                    <svg class="w-14 h-14 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif

                            <div class="p-6 flex-1 flex flex-col">
                                <span class="text-xs font-medium text-indigo-600 uppercase tracking-wider">
                                    {{ $post->published_at ? $post->published_at->isoFormat('D MMM YYYY') : '' }}
                                </span>

                                <h3 class="mt-3 text-lg font-bold text-gray-900 leading-snug group-hover:text-indigo-600 transition">
                                    {{ $post->title }}
                                </h3>

                                @if ($post->short_description)
                                    <p class="mt-3 text-sm text-gray-500 line-clamp-3 flex-1">
                                        {{ $post->short_description }}
                                    </p>
                                @endif

                                <div class="mt-5 pt-4 border-t border-gray-50">
                                    <a href="{{ route('news.detail', $post->slug) }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-500 transition">
                                        Baca Selengkapnya
                                        <svg class="ml-1.5 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-12 text-center">
                    <a href="{{ route('news') }}" class="inline-flex items-center px-8 py-3.5 border border-indigo-200 text-base font-semibold rounded-xl text-indigo-700 bg-indigo-50 hover:bg-indigo-100 transition duration-200">
                        Lihat Semua Berita
                        <svg class="ml-2 -mr-1 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                </div>
            @else
                <div class="bg-gray-50 rounded-2xl p-12 text-center border border-dashed border-gray-200">
                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    <p class="mt-4 text-gray-400 font-medium">Belum ada berita tersedia.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- Gallery Preview Section --}}
    <section class="bg-gray-50 py-16 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between mb-12">
                <div>
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Galeri Kegiatan</h2>
                    <p class="mt-2 text-gray-500">Dokumentasi momen-momen berharga di SMAK Santa Maria</p>
                </div>
                @if ($latestGallery->count() > 0)
                    <a href="{{ route('gallery') }}" class="mt-4 sm:mt-0 inline-flex items-center text-sm font-semibold text-indigo-600 hover:text-indigo-500 transition">
                        Lihat Semua Galeri
                        <svg class="ml-1.5 w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                @endif
            </div>

            @if ($latestGallery->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 lg:gap-6">
                    @foreach ($latestGallery as $post)
                        <a href="{{ route('gallery') }}" class="group relative block aspect-square rounded-2xl overflow-hidden bg-gray-100 shadow-sm hover:shadow-lg transition duration-200">
                            @if ($post->getFirstMediaUrl('images'))
                                <img
                                    src="{{ $post->getFirstMediaUrl('images') }}"
                                    alt="{{ $post->title }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition duration-300"
                                    loading="lazy"
                                >
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-indigo-50 to-purple-50 flex items-center justify-center">
                                    <svg class="w-12 h-12 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition duration-200 flex items-end p-4">
                                <span class="text-white text-sm font-semibold truncate">{{ $post->title }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-12 text-center">
                    <a href="{{ route('gallery') }}" class="inline-flex items-center px-8 py-3.5 border border-indigo-200 text-base font-semibold rounded-xl text-indigo-700 bg-white hover:bg-indigo-50 transition duration-200">
                        Lihat Semua Galeri
                        <svg class="ml-2 -mr-1 w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                </div>
            @else
                <div class="bg-white rounded-2xl p-12 text-center border border-dashed border-gray-200">
                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="mt-4 text-gray-400 font-medium">Belum ada galeri tersedia.</p>
                </div>
            @endif
        </div>
    </section>

    {{-- University Partners Section --}}
    @if ($universityPartners->count() > 0)
        <section class="bg-white py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-14">
                    <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Mitra Universitas</h2>
                    <p class="mt-2 text-gray-500">Universitas mitra kerja sama SMAK Santa Maria Malang</p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-8 items-center">
                    @foreach ($universityPartners as $partner)
                        <a
                            href="{{ $partner->website_url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group flex items-center justify-center p-4 rounded-xl border border-gray-100 bg-gray-50 hover:bg-white hover:border-gray-200 hover:shadow-sm transition-all duration-200 grayscale hover:grayscale-0"
                        >
                            @if ($partner->getFirstMediaUrl('logo'))
                                <img
                                    src="{{ $partner->getFirstMediaUrl('logo') }}"
                                    alt="{{ $partner->name }}"
                                    class="max-h-14 w-auto object-contain transition duration-200"
                                    loading="lazy"
                                >
                            @else
                                <span class="text-sm font-semibold text-gray-500 group-hover:text-indigo-600 transition text-center">
                                    {{ $partner->name }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
