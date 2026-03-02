<div>
    {{-- Page Header --}}
    <section class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 text-white py-20 lg:py-28 overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 1440 400" fill="none">
                <circle cx="300" cy="200" r="200" fill="white" opacity="0.1"/>
                <circle cx="1100" cy="150" r="150" fill="white" opacity="0.08"/>
            </svg>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl sm:text-5xl font-extrabold mb-4" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                {{ __('cms.blog') }}
            </h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                {{ $locale === 'id' ? 'Berita, wawasan, dan artikel terbaru dari tim kami.' : 'Latest news, insights, and articles from our team.' }}
            </p>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Featured Post --}}
            @if($featuredPost)
                <div class="mb-16" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <a href="{{ url($locale . '/blog/' . $featuredPost->slug) }}" class="group block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300">
                        <div class="grid grid-cols-1 lg:grid-cols-2">
                            <div class="aspect-video lg:aspect-auto overflow-hidden">
                                @if($featuredPost->getFirstMediaUrl('featured'))
                                    <img loading="lazy" src="{{ $featuredPost->getFirstMediaUrl('featured') }}" alt="{{ $featuredPost->getTranslation('title', $locale) }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full min-h-[300px] flex items-center justify-center bg-gradient-to-br from-blue-50 to-blue-100">
                                        <svg class="w-16 h-16 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-8 lg:p-12 flex flex-col justify-center">
                                <div class="flex items-center gap-3 mb-4">
                                    @if($featuredPost->category)
                                        <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">
                                            {{ $featuredPost->category->getTranslation('name', $locale) }}
                                        </span>
                                    @endif
                                    <span class="text-sm text-gray-500">{{ $featuredPost->published_at?->translatedFormat('d M Y') }}</span>
                                </div>
                                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4 group-hover:text-blue-600 transition-colors">
                                    {{ $featuredPost->getTranslation('title', $locale) }}
                                </h2>
                                @if($featuredPost->getTranslation('excerpt', $locale))
                                    <p class="text-gray-600 leading-relaxed mb-6">
                                        {{ Str::limit($featuredPost->getTranslation('excerpt', $locale), 200) }}
                                    </p>
                                @endif
                                <div class="flex items-center justify-between">
                                    @if($featuredPost->author)
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                                <span class="text-sm font-bold text-blue-600">{{ substr($featuredPost->author->name, 0, 1) }}</span>
                                            </div>
                                            <span class="text-sm font-medium text-gray-700">{{ $featuredPost->author->name }}</span>
                                        </div>
                                    @endif
                                    <span class="inline-flex items-center text-blue-600 text-sm font-medium">
                                        {{ __('cms.read_more') }}
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                {{-- Posts Grid --}}
                <div class="lg:col-span-2">
                    @if($posts->count())
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                            @foreach($posts as $index => $post)
                                <a href="{{ url($locale . '/blog/' . $post->slug) }}"
                                    class="group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-300 hover:-translate-y-1"
                                    x-data x-intersect="$el.classList.add('animate-fade-in-up')" style="animation-delay: {{ ($index % 4) * 80 }}ms">
                                    <div class="aspect-video bg-gray-100 overflow-hidden">
                                        @if($post->getFirstMediaUrl('featured'))
                                            <img loading="lazy" src="{{ $post->getFirstMediaUrl('featured') }}" alt="{{ $post->getTranslation('title', $locale) }}"
                                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-blue-100">
                                                <svg class="w-12 h-12 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-5">
                                        <div class="flex items-center gap-3 mb-3">
                                            @if($post->category)
                                                <span class="inline-flex items-center px-2.5 py-0.5 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">
                                                    {{ $post->category->getTranslation('name', $locale) }}
                                                </span>
                                            @endif
                                            <span class="text-xs text-gray-500">{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                                        </div>
                                        <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors line-clamp-2">
                                            {{ $post->getTranslation('title', $locale) }}
                                        </h3>
                                        @if($post->getTranslation('excerpt', $locale))
                                            <p class="text-gray-600 text-sm leading-relaxed line-clamp-3">
                                                {{ $post->getTranslation('excerpt', $locale) }}
                                            </p>
                                        @endif
                                        <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                                            @if($post->author)
                                                <span class="text-xs text-gray-500">{{ $post->author->name }}</span>
                                            @endif
                                            <span class="text-xs text-gray-400">
                                                @php
                                                    $content = strip_tags($post->getTranslation('content', $locale));
                                                    $wordCount = str_word_count($content);
                                                    $readTime = max(1, ceil($wordCount / 200));
                                                @endphp
                                                {{ $readTime }} {{ __('cms.min_read') }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        {{-- Pagination --}}
                        @if($posts->hasPages())
                            <div class="mt-12">
                                {{ $posts->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-16">
                            <svg class="mx-auto w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                            </svg>
                            <p class="text-gray-500 text-lg">{{ __('cms.no_results') }}</p>
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-1 space-y-8">
                    {{-- Categories --}}
                    @if($categories->count())
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('cms.category') }}</h3>
                            <div class="space-y-2">
                                @foreach($categories as $cat)
                                    <a href="{{ url($locale . '/blog/category/' . $cat->slug) }}"
                                        class="flex items-center justify-between py-2 px-3 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-blue-600 transition-colors">
                                        <span class="text-sm font-medium">{{ $cat->getTranslation('name', $locale) }}</span>
                                        <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">{{ $cat->posts_count }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Popular Tags --}}
                    @if($popularTags->count())
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('cms.tags') }}</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($popularTags as $tag)
                                    <a href="{{ url($locale . '/blog/tag/' . $tag->slug) }}"
                                        class="inline-flex items-center px-3 py-1 bg-gray-100 text-gray-600 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors">
                                        {{ $tag->getTranslation('name', $locale) }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Recent Posts --}}
                    @if($recentPosts->count())
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">{{ __('cms.latest_news') }}</h3>
                            <div class="space-y-4">
                                @foreach($recentPosts as $recent)
                                    <a href="{{ url($locale . '/blog/' . $recent->slug) }}" class="flex items-start space-x-3 group">
                                        <div class="flex-shrink-0 w-16 h-16 rounded-lg overflow-hidden bg-gray-100">
                                            @if($recent->getFirstMediaUrl('featured'))
                                                <img loading="lazy" src="{{ $recent->getFirstMediaUrl('featured') }}" alt="" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-blue-100">
                                                    <svg class="w-6 h-6 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7"/>
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition-colors line-clamp-2">
                                                {{ $recent->getTranslation('title', $locale) }}
                                            </h4>
                                            <span class="text-xs text-gray-500">{{ $recent->published_at?->translatedFormat('d M Y') }}</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <style>
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</div>
