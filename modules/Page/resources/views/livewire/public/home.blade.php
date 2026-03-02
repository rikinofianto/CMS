<div>
    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-blue-700 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <svg class="w-full h-full" viewBox="0 0 1440 600" fill="none">
                <circle cx="200" cy="300" r="300" fill="white" opacity="0.1"/>
                <circle cx="1200" cy="100" r="200" fill="white" opacity="0.1"/>
                <circle cx="800" cy="500" r="250" fill="white" opacity="0.05"/>
            </svg>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-36">
            <div class="max-w-3xl" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                    {{ $page?->getTranslation('title', $locale) ?? __('cms.home') }}
                </h1>
                @if($page?->getTranslation('subtitle', $locale))
                    <p class="text-xl sm:text-2xl text-blue-100 mb-8 leading-relaxed">
                        {{ $page->getTranslation('subtitle', $locale) }}
                    </p>
                @endif
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ url($locale . '/services') }}"
                        class="inline-flex items-center justify-center px-8 py-3.5 bg-white text-blue-900 font-semibold rounded-xl hover:bg-blue-50 transition-all duration-300 shadow-lg hover:shadow-xl">
                        {{ __('cms.our_services') }}
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                    <a href="{{ url($locale . '/contact') }}"
                        class="inline-flex items-center justify-center px-8 py-3.5 border-2 border-white text-white font-semibold rounded-xl hover:bg-white hover:text-blue-900 transition-all duration-300">
                        {{ __('cms.contact') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- About Summary Section --}}
    @if($page?->getTranslation('content', $locale))
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                        @if($page->getFirstMediaUrl('featured'))
                            <div class="rounded-2xl overflow-hidden shadow-lg">
                                <img loading="lazy" src="{{ $page->getFirstMediaUrl('featured') }}" alt="{{ $page->getTranslation('title', $locale) }}" class="w-full h-auto object-cover">
                            </div>
                        @else
                            <div class="rounded-2xl bg-gradient-to-br from-blue-100 to-blue-200 aspect-video flex items-center justify-center">
                                <svg class="w-24 h-24 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div x-data x-intersect="$el.classList.add('animate-fade-in-up')" style="animation-delay: 200ms">
                        <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">{{ __('cms.about') }}</h2>
                        <div class="w-16 h-1 bg-blue-600 rounded mb-6"></div>
                        <div class="prose prose-lg text-gray-600 leading-relaxed">
                            {!! nl2br(e($page->getTranslation('content', $locale))) !!}
                        </div>
                        <a href="{{ url($locale . '/about') }}"
                            class="inline-flex items-center mt-6 text-blue-600 font-semibold hover:text-blue-800 transition-colors">
                            {{ __('cms.learn_more') }}
                            <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Featured Services Section --}}
    @if($featuredServices->count())
        <section class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">{{ __('cms.our_services') }}</h2>
                    <div class="w-16 h-1 bg-blue-600 rounded mx-auto mb-4"></div>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        {{ $locale === 'id' ? 'Solusi terbaik untuk kebutuhan bisnis Anda.' : 'The best solutions for your business needs.' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($featuredServices as $index => $service)
                        <a href="{{ url($locale . '/services/' . $service->slug) }}"
                            class="group bg-white rounded-xl shadow-sm border border-gray-100 p-8 hover:shadow-md transition-all duration-300 hover:-translate-y-1"
                            x-data x-intersect="$el.classList.add('animate-fade-in-up')" style="animation-delay: {{ $index * 100 }}ms">
                            @if($service->icon)
                                <div class="inline-flex items-center justify-center w-14 h-14 bg-blue-100 text-blue-600 rounded-xl mb-5 text-2xl group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                    {{ $service->icon }}
                                </div>
                            @else
                                <div class="inline-flex items-center justify-center w-14 h-14 bg-blue-100 text-blue-600 rounded-xl mb-5 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>
                            @endif
                            <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors">
                                {{ $service->getTranslation('title', $locale) }}
                            </h3>
                            @if($service->getTranslation('excerpt', $locale))
                                <p class="text-gray-600 leading-relaxed">
                                    {{ Str::limit($service->getTranslation('excerpt', $locale), 120) }}
                                </p>
                            @endif
                            <span class="inline-flex items-center mt-4 text-blue-600 text-sm font-medium group-hover:translate-x-1 transition-transform">
                                {{ __('cms.learn_more') }}
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </span>
                        </a>
                    @endforeach
                </div>

                <div class="text-center mt-12" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <a href="{{ url($locale . '/services') }}"
                        class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors duration-300">
                        {{ __('cms.view_all') }}
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Testimonials Section --}}
    @if($testimonials->count())
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">{{ __('cms.testimonials') }}</h2>
                    <div class="w-16 h-1 bg-blue-600 rounded mx-auto mb-4"></div>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        {{ $locale === 'id' ? 'Apa kata klien kami tentang layanan kami.' : 'What our clients say about our services.' }}
                    </p>
                </div>

                <div x-data="{
                    currentSlide: 0,
                    totalSlides: {{ $testimonials->count() }},
                    autoplay: null,
                    init() {
                        this.autoplay = setInterval(() => { this.next() }, 5000);
                    },
                    next() {
                        this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                    },
                    prev() {
                        this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
                    }
                }" class="relative">
                    <div class="overflow-hidden rounded-2xl">
                        @foreach($testimonials as $index => $testimonial)
                            <div x-show="currentSlide === {{ $index }}"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0 transform translate-x-4"
                                x-transition:enter-end="opacity-100 transform translate-x-0"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                class="bg-gray-50 rounded-2xl shadow-sm p-8 sm:p-12">
                                <div class="flex flex-col items-center text-center">
                                    {{-- Stars --}}
                                    <div class="flex mb-6">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-6 h-6 {{ $i <= $testimonial->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <blockquote class="text-xl text-gray-700 italic mb-8 max-w-2xl leading-relaxed">
                                        "{{ $testimonial->getTranslation('content', $locale) }}"
                                    </blockquote>
                                    @if($testimonial->getFirstMediaUrl('photo'))
                                        <img loading="lazy" src="{{ $testimonial->getFirstMediaUrl('photo') }}" alt="{{ $testimonial->author_name }}"
                                            class="w-16 h-16 rounded-full object-cover mb-4 ring-4 ring-blue-100">
                                    @else
                                        <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center mb-4 ring-4 ring-blue-50">
                                            <span class="text-2xl font-bold text-blue-600">{{ substr($testimonial->author_name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    <div class="font-semibold text-gray-900">{{ $testimonial->author_name }}</div>
                                    @if($testimonial->author_position || $testimonial->company)
                                        <div class="text-sm text-gray-500">
                                            {{ $testimonial->author_position }}{{ $testimonial->author_position && $testimonial->company ? ' - ' : '' }}{{ $testimonial->company }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Navigation arrows --}}
                    @if($testimonials->count() > 1)
                        <button @click="prev()" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 w-10 h-10 bg-white rounded-full shadow-md flex items-center justify-center text-gray-600 hover:text-blue-600 hover:shadow-lg transition-all hidden md:flex">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button @click="next()" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 w-10 h-10 bg-white rounded-full shadow-md flex items-center justify-center text-gray-600 hover:text-blue-600 hover:shadow-lg transition-all hidden md:flex">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                        <div class="flex justify-center mt-8 space-x-2">
                            @foreach($testimonials as $index => $t)
                                <button @click="currentSlide = {{ $index }}"
                                    :class="currentSlide === {{ $index }} ? 'bg-blue-600 w-8' : 'bg-gray-300 w-3'"
                                    class="h-3 rounded-full transition-all duration-300"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Client Logos --}}
    @if($clientLogos->count())
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-10" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">{{ __('cms.our_clients') }}</h2>
                    <div class="w-16 h-1 bg-blue-600 rounded mx-auto"></div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-8 items-center" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    @foreach($clientLogos as $logo)
                        <div class="flex items-center justify-center p-4 grayscale hover:grayscale-0 transition-all duration-300 opacity-60 hover:opacity-100">
                            @if($logo->getFirstMediaUrl('logo'))
                                @if($logo->url)
                                    <a href="{{ $logo->url }}" target="_blank" rel="noopener noreferrer">
                                        <img loading="lazy" src="{{ $logo->getFirstMediaUrl('logo') }}" alt="{{ $logo->name }}" class="max-h-12 w-auto object-contain">
                                    </a>
                                @else
                                    <img loading="lazy" src="{{ $logo->getFirstMediaUrl('logo') }}" alt="{{ $logo->name }}" class="max-h-12 w-auto object-contain">
                                @endif
                            @else
                                <span class="text-sm font-semibold text-gray-400">{{ $logo->name }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CTA Section --}}
    <section class="py-20 bg-gradient-to-r from-blue-700 to-blue-900 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
            <h2 class="text-3xl sm:text-4xl font-bold mb-6">
                {{ $locale === 'id' ? 'Siap Untuk Memulai?' : 'Ready to Get Started?' }}
            </h2>
            <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                {{ $locale === 'id' ? 'Hubungi kami sekarang untuk mendiskusikan kebutuhan Anda dan dapatkan solusi terbaik.' : 'Contact us now to discuss your needs and get the best solutions.' }}
            </p>
            <a href="{{ url($locale . '/contact') }}"
                class="inline-flex items-center px-8 py-4 bg-white text-blue-900 font-semibold rounded-xl hover:bg-blue-50 transition-all duration-300 shadow-lg hover:shadow-xl">
                {{ $locale === 'id' ? 'Hubungi Kami Sekarang' : 'Contact Us Now' }}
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
