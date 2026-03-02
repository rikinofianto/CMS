<div>
    {{-- Breadcrumb --}}
    <section class="bg-gray-50 border-b border-gray-200 pt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center text-sm text-gray-500 space-x-2">
                <a href="{{ url($locale) }}" class="hover:text-blue-600 transition-colors">{{ __('cms.home') }}</a>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                <a href="{{ url($locale . '/blog') }}" class="hover:text-blue-600 transition-colors">{{ __('cms.blog') }}</a>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                <span class="text-gray-900 font-medium line-clamp-1">{{ $post->getTranslation('title', $locale) }}</span>
            </nav>
        </div>
    </section>

    {{-- Article --}}
    <article class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Article Header --}}
            <header class="mb-10" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                <div class="flex flex-wrap items-center gap-3 mb-6">
                    @if($post->category)
                        <a href="{{ url($locale . '/blog/category/' . $post->category->slug) }}"
                            class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 text-sm font-semibold rounded-full hover:bg-blue-200 transition-colors">
                            {{ $post->category->getTranslation('name', $locale) }}
                        </a>
                    @endif
                    <span class="text-sm text-gray-500">{{ $post->published_at?->translatedFormat('d F Y') }}</span>
                    <span class="text-sm text-gray-400">{{ $readingTime }} {{ __('cms.min_read') }}</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 leading-tight mb-6">
                    {{ $post->getTranslation('title', $locale) }}
                </h1>

                @if($post->getTranslation('excerpt', $locale))
                    <p class="text-xl text-gray-600 leading-relaxed mb-6">
                        {{ $post->getTranslation('excerpt', $locale) }}
                    </p>
                @endif

                @if($post->author)
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                            <span class="text-lg font-bold text-blue-600">{{ substr($post->author->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900">{{ $post->author->name }}</div>
                            <div class="text-sm text-gray-500">{{ __('cms.published_at') }} {{ $post->published_at?->translatedFormat('d F Y') }}</div>
                        </div>
                    </div>
                @endif
            </header>

            {{-- Featured Image --}}
            @if($post->getFirstMediaUrl('featured'))
                <div class="rounded-2xl overflow-hidden shadow-lg mb-12" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <img loading="lazy" src="{{ $post->getFirstMediaUrl('featured') }}" alt="{{ $post->getTranslation('title', $locale) }}"
                        class="w-full h-auto object-cover">
                </div>
            @endif

            {{-- Article Content --}}
            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed mb-12
                prose-headings:text-gray-900 prose-headings:font-bold
                prose-a:text-blue-600 prose-a:no-underline hover:prose-a:underline
                prose-img:rounded-xl prose-img:shadow-lg"
                x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                {!! $post->getTranslation('content', $locale) !!}
            </div>

            {{-- Tags --}}
            @if($post->tags->count())
                <div class="flex flex-wrap items-center gap-2 mb-12 pb-8 border-b border-gray-200" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <span class="text-sm font-semibold text-gray-700 mr-2">{{ __('cms.tags') }}:</span>
                    @foreach($post->tags as $tag)
                        <a href="{{ url($locale . '/blog/tag/' . $tag->slug) }}"
                            class="inline-flex items-center px-3 py-1 bg-gray-100 text-gray-600 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors">
                            #{{ $tag->getTranslation('name', $locale) }}
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Share Buttons --}}
            <div class="mb-12 pb-8 border-b border-gray-200" x-data="{ copied: false }" x-intersect="$el.classList.add('animate-fade-in-up')">
                <h4 class="text-sm font-semibold text-gray-700 mb-4">{{ __('cms.share') }}:</h4>
                <div class="flex flex-wrap items-center gap-3">
                    {{-- Copy Link --}}
                    <button @click="navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)"
                        class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        <span x-text="copied ? '{{ $locale === 'id' ? 'Tersalin!' : 'Copied!' }}' : '{{ $locale === 'id' ? 'Salin Link' : 'Copy Link' }}'"></span>
                    </button>

                    {{-- Twitter/X --}}
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url($locale . '/blog/' . $post->slug)) }}&text={{ urlencode($post->getTranslation('title', $locale)) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        Twitter
                    </a>

                    {{-- Facebook --}}
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url($locale . '/blog/' . $post->slug)) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        Facebook
                    </a>

                    {{-- WhatsApp --}}
                    <a href="https://wa.me/?text={{ urlencode($post->getTranslation('title', $locale) . ' - ' . url($locale . '/blog/' . $post->slug)) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center px-4 py-2 bg-green-500 text-white text-sm font-medium rounded-lg hover:bg-green-600 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </article>

    {{-- Related Posts --}}
    @if($relatedPosts->count())
        <section class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">{{ __('cms.related_posts') }}</h2>
                    <div class="w-16 h-1 bg-blue-600 rounded mx-auto"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($relatedPosts as $index => $related)
                        <a href="{{ url($locale . '/blog/' . $related->slug) }}"
                            class="group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-300 hover:-translate-y-1"
                            x-data x-intersect="$el.classList.add('animate-fade-in-up')" style="animation-delay: {{ $index * 100 }}ms">
                            <div class="aspect-video bg-gray-100 overflow-hidden">
                                @if($related->getFirstMediaUrl('featured'))
                                    <img loading="lazy" src="{{ $related->getFirstMediaUrl('featured') }}" alt="{{ $related->getTranslation('title', $locale) }}"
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
                                    @if($related->category)
                                        <span class="inline-flex items-center px-2.5 py-0.5 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">
                                            {{ $related->category->getTranslation('name', $locale) }}
                                        </span>
                                    @endif
                                    <span class="text-xs text-gray-500">{{ $related->published_at?->translatedFormat('d M Y') }}</span>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition-colors line-clamp-2">
                                    {{ $related->getTranslation('title', $locale) }}
                                </h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <style>
        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</div>
