<div>
    {{-- Breadcrumb --}}
    <section class="bg-gray-50 border-b border-gray-200 pt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center text-sm text-gray-500 space-x-2">
                <a href="{{ url($locale) }}" class="hover:text-blue-600 transition-colors">{{ __('cms.home') }}</a>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                <a href="{{ url($locale . '/portfolio') }}" class="hover:text-blue-600 transition-colors">{{ __('cms.portfolio') }}</a>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                <span class="text-gray-900 font-medium">{{ $portfolio->getTranslation('title', $locale) }}</span>
            </nav>
        </div>
    </section>

    {{-- Portfolio Content --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                {{-- Main Content --}}
                <div class="lg:col-span-2">
                    {{-- Image Gallery --}}
                    @if(count($galleryImages))
                        <div x-data="{ lightbox: false, current: @entangle('selectedImage') }" x-intersect="$el.classList.add('animate-fade-in-up')">
                            {{-- Main Image --}}
                            <div class="rounded-2xl overflow-hidden shadow-lg mb-4 cursor-pointer" @click="lightbox = true">
                                <img loading="lazy" src="{{ $galleryImages[$selectedImage] ?? $galleryImages[0] }}" alt="{{ $portfolio->getTranslation('title', $locale) }}"
                                    class="w-full h-auto object-cover aspect-video">
                            </div>

                            {{-- Thumbnails --}}
                            @if(count($galleryImages) > 1)
                                <div class="grid grid-cols-5 gap-3">
                                    @foreach($galleryImages as $idx => $image)
                                        <button wire:click="selectImage({{ $idx }})"
                                            class="rounded-lg overflow-hidden aspect-square border-2 transition-all duration-200 {{ $selectedImage === $idx ? 'border-blue-600 ring-2 ring-blue-200' : 'border-transparent hover:border-gray-300' }}">
                                            <img loading="lazy" src="{{ $image }}" alt="" class="w-full h-full object-cover">
                                        </button>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Lightbox --}}
                            <div x-show="lightbox" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                class="fixed inset-0 z-[60] bg-black/90 flex items-center justify-center p-4" @click.self="lightbox = false" @keydown.escape.window="lightbox = false">
                                <button @click="lightbox = false" class="absolute top-6 right-6 text-white hover:text-gray-300 transition-colors">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                                @if(count($galleryImages) > 1)
                                    <button @click="current = (current - 1 + {{ count($galleryImages) }}) % {{ count($galleryImages) }}; $wire.selectImage(current)"
                                        class="absolute left-6 text-white hover:text-gray-300 transition-colors">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                        </svg>
                                    </button>
                                    <button @click="current = (current + 1) % {{ count($galleryImages) }}; $wire.selectImage(current)"
                                        class="absolute right-6 text-white hover:text-gray-300 transition-colors">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </button>
                                @endif
                                <img loading="lazy" :src="@js($galleryImages) + '[' + current + ']'" alt="" class="max-w-full max-h-[85vh] object-contain rounded-lg">
                            </div>
                        </div>
                    @endif

                    {{-- Content --}}
                    <div class="mt-10" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-6">
                            {{ $portfolio->getTranslation('title', $locale) }}
                        </h1>

                        @if($portfolio->getTranslation('excerpt', $locale))
                            <p class="text-xl text-gray-600 leading-relaxed mb-8">
                                {{ $portfolio->getTranslation('excerpt', $locale) }}
                            </p>
                        @endif

                        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                            {!! $portfolio->getTranslation('content', $locale) !!}
                        </div>
                    </div>
                </div>

                {{-- Sidebar - Project Info --}}
                <div class="lg:col-span-1">
                    <div class="bg-gray-50 rounded-2xl p-6 sticky top-28" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                        <h3 class="text-xl font-bold text-gray-900 mb-6">
                            {{ $locale === 'id' ? 'Informasi Proyek' : 'Project Info' }}
                        </h3>
                        <div class="space-y-5">
                            @if($portfolio->client_name)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 mb-1">{{ $locale === 'id' ? 'Klien' : 'Client' }}</dt>
                                    <dd class="text-gray-900 font-semibold">{{ $portfolio->client_name }}</dd>
                                </div>
                            @endif
                            @if($portfolio->category)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 mb-1">{{ __('cms.category') }}</dt>
                                    <dd>
                                        <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 text-sm font-medium rounded-full">
                                            {{ $portfolio->category->getTranslation('name', $locale) }}
                                        </span>
                                    </dd>
                                </div>
                            @endif
                            @if($portfolio->completion_date)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 mb-1">{{ $locale === 'id' ? 'Tanggal Selesai' : 'Completion Date' }}</dt>
                                    <dd class="text-gray-900 font-semibold">{{ $portfolio->completion_date->translatedFormat('F Y') }}</dd>
                                </div>
                            @endif
                            @if($portfolio->project_url)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500 mb-1">{{ $locale === 'id' ? 'URL Proyek' : 'Project URL' }}</dt>
                                    <dd>
                                        <a href="{{ $portfolio->project_url }}" target="_blank" rel="noopener noreferrer"
                                            class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium text-sm">
                                            {{ $locale === 'id' ? 'Kunjungi Situs' : 'Visit Site' }}
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                        </a>
                                    </dd>
                                </div>
                            @endif
                        </div>

                        {{-- Back Button --}}
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <a href="{{ url($locale . '/portfolio') }}"
                                class="inline-flex items-center text-gray-600 hover:text-blue-600 font-medium transition-colors">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
                                </svg>
                                {{ __('cms.back') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Related Portfolios --}}
    @if($relatedPortfolios->count())
        <section class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">
                        {{ $locale === 'id' ? 'Proyek Terkait' : 'Related Projects' }}
                    </h2>
                    <div class="w-16 h-1 bg-blue-600 rounded mx-auto"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($relatedPortfolios as $index => $related)
                        <a href="{{ url($locale . '/portfolio/' . $related->slug) }}"
                            class="group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300"
                            x-data x-intersect="$el.classList.add('animate-fade-in-up')" style="animation-delay: {{ $index * 100 }}ms">
                            <div class="aspect-[4/3] bg-gray-100 overflow-hidden">
                                @if($related->getFirstMediaUrl('featured'))
                                    <img loading="lazy" src="{{ $related->getFirstMediaUrl('featured') }}" alt="{{ $related->getTranslation('title', $locale) }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-blue-100">
                                        <svg class="w-12 h-12 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="p-5">
                                <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                                    {{ $related->getTranslation('title', $locale) }}
                                </h3>
                                @if($related->category)
                                    <span class="text-sm text-gray-500">{{ $related->category->getTranslation('name', $locale) }}</span>
                                @endif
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
    </style>
</div>
