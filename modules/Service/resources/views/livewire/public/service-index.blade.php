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
                {{ __('cms.our_services') }}
            </h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                {{ $locale === 'id' ? 'Solusi profesional yang dirancang untuk memenuhi kebutuhan bisnis Anda.' : 'Professional solutions designed to meet your business needs.' }}
            </p>
        </div>
    </section>

    {{-- Category Filters --}}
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

    {{-- Services Grid --}}
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($services->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($services as $index => $service)
                        <a href="{{ url($locale . '/services/' . $service->slug) }}"
                            class="group bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-300 hover:-translate-y-1"
                            x-data x-intersect="$el.classList.add('animate-fade-in-up')" style="animation-delay: {{ $index * 80 }}ms">
                            {{-- Featured Image --}}
                            <div class="aspect-video bg-gray-100 overflow-hidden">
                                @if($service->getFirstMediaUrl('featured'))
                                    <img loading="lazy" src="{{ $service->getFirstMediaUrl('featured') }}" alt="{{ $service->getTranslation('title', $locale) }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-blue-100">
                                        @if($service->icon)
                                            <span class="text-4xl">{{ $service->icon }}</span>
                                        @else
                                            <svg class="w-12 h-12 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                            </svg>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <div class="p-6">
                                @if($service->icon)
                                    <div class="inline-flex items-center justify-center w-10 h-10 bg-blue-100 text-blue-600 rounded-lg mb-3 text-lg">
                                        {{ $service->icon }}
                                    </div>
                                @endif
                                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">
                                    {{ $service->getTranslation('title', $locale) }}
                                </h3>
                                @if($service->getTranslation('excerpt', $locale))
                                    <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                        {{ Str::limit($service->getTranslation('excerpt', $locale), 150) }}
                                    </p>
                                @endif
                                <span class="inline-flex items-center text-blue-600 text-sm font-medium group-hover:translate-x-1 transition-transform">
                                    {{ __('cms.learn_more') }}
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="mx-auto w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <p class="text-gray-500 text-lg">{{ __('cms.no_results') }}</p>
                </div>
            @endif
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="py-20 bg-gradient-to-r from-blue-700 to-blue-900 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
            <h2 class="text-3xl sm:text-4xl font-bold mb-6">
                {{ $locale === 'id' ? 'Butuh Layanan Khusus?' : 'Need a Custom Service?' }}
            </h2>
            <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                {{ $locale === 'id' ? 'Hubungi kami untuk mendiskusikan kebutuhan spesifik Anda. Tim kami siap membantu.' : 'Contact us to discuss your specific needs. Our team is ready to help.' }}
            </p>
            <a href="{{ url($locale . '/contact') }}"
                class="inline-flex items-center px-8 py-4 bg-white text-blue-900 font-semibold rounded-xl hover:bg-blue-50 transition-all duration-300 shadow-lg hover:shadow-xl">
                {{ __('cms.contact') }}
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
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
