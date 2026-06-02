<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-12">
    <div class="border-b border-gray-200 pb-5 mb-8">
        <h2 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">School Bulletin</h2>
        <p class="mt-2 text-sm text-gray-500">Stay up to date with the latest announcements and publications.</p>
    </div>

    <!-- Grid Layout -->
    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
        @forelse($posts as $post)
            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-md transition duration-200">
                <!-- Cover Image (TomatoPHP uses Media Library or a 'feature_image' column) -->
                @if($post->feature_image)
                    <img class="h-48 w-full object-cover" src="{{ $post->feature_image }}" alt="{{ $post->title }}">
                @else
                    <div class="h-48 w-full bg-gradient-to-br from-indigo-50 to-purple-50 flex items-center justify-center">
                        <svg class="h-12 w-12 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    </div>
                @endif

                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div class="flex-1">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-800">
                            {{ $post->category?->name ?? 'Announcement' }}
                        </span>
                        <h3 class="mt-4 text-xl font-bold text-gray-900 leading-tight">
                            {{ $post->title }}
                        </h3>
                        <p class="mt-3 text-sm text-gray-500 line-clamp-3">
                            {{ $post->short_description ?? strip_tags($post->body) }}
                        </p>
                    </div>

                    <div class="mt-6 border-t border-gray-50 pt-4 flex items-center justify-between">
                        <span class="text-xs text-gray-400">{{ $post->created_at->format('M d, Y') }}</span>
                        <a href="/blog/{{ $post->slug }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">
                            Read entry &rarr;
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white rounded-xl p-12 text-center border border-dashed border-gray-200">
                <p class="text-gray-400 font-medium">No published updates found.</p>
            </div>
        @endforelse
    </div>

    <!-- Livewire Pagination Links -->
    <div class="mt-12">
        {{ $posts->links() }}
    </div>
</div>
