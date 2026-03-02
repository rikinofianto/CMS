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
                {{ __('cms.our_portfolio') }}
            </h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                {{ $locale === 'id' ? 'Lihat karya terbaik kami dan proyek-proyek yang telah kami selesaikan.' : 'See our best work and the projects we have completed.' }}
            </p>
        </div>
    </section>

    {{-- Category Filter --}}
    @if($categories->count())
        <section class="py-8 bg-white border-b border-gray-100 sticky top-20 z-40 backdrop-blur-md bg-white/95">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-center gap-3 justify-center">
                    <button wire:click="filterCategory(null)"
                        class="px-5 py-2 rounded-full text-sm font-medium transition-all duration-300 {{ !$category ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        {{ __('cms.all_categories') }}
                    </button>
                    @foreach($categories as $cat)
                        <button wire:click="filterCategory('{{ $cat->slug }}')"
                            class="px-5 py-2 rounded-full text-sm font-medium transition-all duration-300 {{ $category === $cat->slug ? 'bg-blue-600 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            {{ $cat->getTranslation('name', $locale) }}
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Portfolio Grid --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($portfolios->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($portfolios as $index => $portfolio)
                        <a href="{{ url($locale . '/portfolio/' . $portfolio->slug) }}"
                            class="group relative bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300"
                            x-data x-intersect="$el.classList.add('animate-fade-in-up')" style="animation-delay: {{ ($index % 6) * 80 }}ms">
                            {{-- Image --}}
                            <div class="aspect-[4/3] bg-gray-100 overflow-hidden relative">
                                @if($portfolio->getFirstMediaUrl('featured'))
                                    <img loading="lazy" src="{{ $portfolio->getFirstMediaUrl('featured') }}" alt="{{ $portfolio->getTranslation('title', $locale) }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-blue-100">
                                        <svg class="w-16 h-16 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                                {{-- Hover Overlay --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-blue-900/80 via-blue-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end">
                                    <div class="p-6 text-white w-full">
                                        <h3 class="text-lg font-bold mb-1">{{ $portfolio->getTranslation('title', $locale) }}</h3>
                                        @if($portfolio->category)
                                            <span class="text-blue-200 text-sm">{{ $portfolio->category->getTranslation('name', $locale) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            {{-- Info --}}
                            <div class="p-5">
                                <h3 class="text-lg font-bold text-gray-900 mb-1 group-hover:text-blue-600 transition-colors">
                                    {{ $portfolio->getTranslation('title', $locale) }}
                                </h3>
                                @if($portfolio->category)
                                    <span class="text-sm text-gray-500">{{ $portfolio->category->getTranslation('name', $locale) }}</span>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($portfolios->hasPages())
                    <div class="mt-12">
                        {{ $portfolios->links() }}
                    </div>
                @endif
            @else
                <div class="text-center py-16">
                    <svg class="mx-auto w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-gray-500 text-lg">{{ __('cms.no_results') }}</p>
                </div>
            @endif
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
    </style>
</div>
