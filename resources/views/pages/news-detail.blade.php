<x-layouts.app title="{{ $post->title }}">
    <!-- Breadcrumb -->
    <div class="bg-indigo-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center text-sm text-indigo-100">
                <a href="/" class="hover:text-white transition">Beranda</a>
                <svg class="mx-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <a href="{{ route('news') }}" class="hover:text-white transition">Berita</a>
                <svg class="mx-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-white font-medium truncate max-w-xs">{{ $post->title }}</span>
            </nav>
        </div>
    </div>

    <!-- Article Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-4xl mx-auto">
            <!-- Feature Image -->
            @php $featureImage = $post->getFirstMediaUrl('feature_image'); @endphp
            @if($featureImage)
                <div class="rounded-2xl overflow-hidden shadow-sm mb-10">
                    <img
                        src="{{ $featureImage }}"
                        alt="{{ $post->title }}"
                        class="w-full h-80 sm:h-96 object-cover"
                    >
                </div>
            @endif

            <!-- Meta Info -->
            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-6">
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>{{ $post->published_at ? $post->published_at->format('d F Y') : $post->created_at->format('d F Y') }}</span>
                </div>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span>{{ number_format($post->views) }} dilihat</span>
                </div>
            </div>

            <!-- Title -->
            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight mb-8">
                {{ $post->title }}
            </h1>

            <!-- Divider -->
            <div class="h-1 w-16 bg-indigo-500 rounded-full mb-10"></div>

            <!-- Body -->
            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                {!! $post->body !!}
            </div>

            <!-- Gallery Images -->
            @php $images = $post->getMedia('images'); @endphp
            @if($images && $images->count() > 0)
                <div class="mt-16">
                    <h2 class="text-2xl font-bold text-gray-900 mb-8">Galeri Foto</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach($images as $image)
                            <div class="group relative overflow-hidden rounded-xl shadow-sm bg-gray-100">
                                <a href="{{ $image->getUrl() }}" target="_blank" rel="noopener noreferrer">
                                    <img
                                        src="{{ $image->getUrl() }}"
                                        alt="Galeri {{ $post->title }}"
                                        class="w-full h-48 object-cover transition duration-300 group-hover:scale-105"
                                    >
                                    <div class="absolute inset-0 bg-black opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Related Posts -->
            @if($relatedPosts && $relatedPosts->count() > 0)
                <div class="mt-20 pt-12 border-t border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900 mb-10">Berita Terkait</h2>
                    <div class="grid gap-8 md:grid-cols-3">
                        @foreach($relatedPosts as $related)
                            <a href="{{ route('news.detail', $related->slug) }}" class="group block">
                                <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col h-full hover:shadow-md transition-all duration-200">
                                    @php $relImage = $related->getFirstMediaUrl('feature_image'); @endphp
                                    @if($relImage)
                                        <div class="relative overflow-hidden">
                                            <img
                                                src="{{ $relImage }}"
                                                alt="{{ $related->title }}"
                                                class="h-44 w-full object-cover transition duration-300 group-hover:scale-105"
                                            >
                                        </div>
                                    @else
                                        <div class="h-44 w-full bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                                            <svg class="h-12 w-12 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="p-5 flex-1 flex flex-col">
                                        <div class="flex items-center text-xs text-gray-400 mb-2">
                                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span>{{ $related->published_at ? $related->published_at->format('d M Y') : $related->created_at->format('d M Y') }}</span>
                                        </div>
                                        <h3 class="text-base font-bold text-gray-900 leading-snug group-hover:text-indigo-600 transition line-clamp-2">
                                            {{ $related->title }}
                                        </h3>
                                        @if($related->short_description)
                                            <p class="mt-2 text-sm text-gray-500 line-clamp-2 flex-1">
                                                {{ $related->short_description }}
                                            </p>
                                        @endif
                                    </div>
                                </article>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
