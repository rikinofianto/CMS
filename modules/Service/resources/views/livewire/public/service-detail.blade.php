<div>
    {{-- Breadcrumb --}}
    <section class="bg-gray-50 border-b border-gray-200 pt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center text-sm text-gray-500 space-x-2">
                <a href="{{ url($locale) }}" class="hover:text-blue-600 transition-colors">{{ __('cms.home') }}</a>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                <a href="{{ url($locale . '/services') }}" class="hover:text-blue-600 transition-colors">{{ __('cms.services') }}</a>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                <span class="text-gray-900 font-medium">{{ $service->getTranslation('title', $locale) }}</span>
            </nav>
        </div>
    </section>

    {{-- Service Content --}}
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                {{-- Main Content --}}
                <div class="lg:col-span-2" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    {{-- Featured Image --}}
                    @if($service->getFirstMediaUrl('featured'))
                        <div class="rounded-2xl overflow-hidden shadow-lg mb-8">
                            <img loading="lazy" src="{{ $service->getFirstMediaUrl('featured') }}" alt="{{ $service->getTranslation('title', $locale) }}"
                                class="w-full h-auto object-cover">
                        </div>
                    @endif

                    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-4">
                        {{ $service->getTranslation('title', $locale) }}
                    </h1>

                    @if($service->category)
                        <div class="mb-6">
                            <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-700 text-sm font-medium rounded-full">
                                {{ $service->category->getTranslation('name', $locale) }}
                            </span>
                        </div>
                    @endif

                    @if($service->getTranslation('excerpt', $locale))
                        <p class="text-xl text-gray-600 leading-relaxed mb-8">
                            {{ $service->getTranslation('excerpt', $locale) }}
                        </p>
                    @endif

                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        {!! $service->getTranslation('content', $locale) !!}
                    </div>
                </div>

                {{-- Sidebar --}}
                <div class="lg:col-span-1">
                    {{-- Benefits --}}
                    @if($service->benefits->count())
                        <div class="bg-gray-50 rounded-2xl p-6 mb-8" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                            <h3 class="text-xl font-bold text-gray-900 mb-4">
                                {{ $locale === 'id' ? 'Keunggulan' : 'Benefits' }}
                            </h3>
                            <div class="space-y-4">
                                @foreach($service->benefits as $benefit)
                                    <div class="flex items-start space-x-3">
                                        <div class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mt-0.5">
                                            @if($benefit->icon)
                                                <span class="text-sm">{{ $benefit->icon }}</span>
                                            @else
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900 text-sm">{{ $benefit->getTranslation('title', $locale) }}</h4>
                                            @if($benefit->getTranslation('description', $locale))
                                                <p class="text-gray-600 text-sm mt-1">{{ $benefit->getTranslation('description', $locale) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- CTA Sidebar --}}
                    <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl p-6 text-white" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                        <h3 class="text-xl font-bold mb-3">
                            {{ $locale === 'id' ? 'Tertarik dengan layanan ini?' : 'Interested in this service?' }}
                        </h3>
                        <p class="text-blue-100 text-sm mb-6">
                            {{ $locale === 'id' ? 'Hubungi kami untuk konsultasi gratis dan penawaran terbaik.' : 'Contact us for a free consultation and the best offer.' }}
                        </p>
                        <a href="{{ url($locale . '/contact') }}"
                            class="inline-flex items-center w-full justify-center px-6 py-3 bg-white text-blue-700 font-semibold rounded-xl hover:bg-blue-50 transition-colors duration-300">
                            {{ __('cms.contact') }}
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Case Studies --}}
    @if($service->caseStudies->count())
        <section class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">
                        {{ $locale === 'id' ? 'Studi Kasus' : 'Case Studies' }}
                    </h2>
                    <div class="w-16 h-1 bg-blue-600 rounded mx-auto"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($service->caseStudies as $index => $caseStudy)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-all duration-300"
                            x-data x-intersect="$el.classList.add('animate-fade-in-up')" style="animation-delay: {{ $index * 100 }}ms">
                            @if($caseStudy->getFirstMediaUrl('featured'))
                                <div class="aspect-video overflow-hidden">
                                    <img loading="lazy" src="{{ $caseStudy->getFirstMediaUrl('featured') }}" alt="{{ $caseStudy->getTranslation('title', $locale) }}"
                                        class="w-full h-full object-cover">
                                </div>
                            @endif
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $caseStudy->getTranslation('title', $locale) }}</h3>
                                @if($caseStudy->client_name)
                                    <p class="text-sm text-blue-600 font-medium mb-2">{{ $caseStudy->client_name }}</p>
                                @endif
                                @if($caseStudy->getTranslation('result', $locale))
                                    <p class="text-gray-600 text-sm leading-relaxed">
                                        {{ Str::limit($caseStudy->getTranslation('result', $locale), 150) }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Related Services --}}
    @if($relatedServices->count())
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">
                        {{ $locale === 'id' ? 'Layanan Terkait' : 'Related Services' }}
                    </h2>
                    <div class="w-16 h-1 bg-blue-600 rounded mx-auto"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($relatedServices as $index => $related)
                        <a href="{{ url($locale . '/services/' . $related->slug) }}"
                            class="group bg-gray-50 rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-all duration-300 hover:-translate-y-1"
                            x-data x-intersect="$el.classList.add('animate-fade-in-up')" style="animation-delay: {{ $index * 100 }}ms">
                            @if($related->icon)
                                <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 text-blue-600 rounded-xl mb-4 text-xl group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                    {{ $related->icon }}
                                </div>
                            @endif
                            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">
                                {{ $related->getTranslation('title', $locale) }}
                            </h3>
                            @if($related->getTranslation('excerpt', $locale))
                                <p class="text-gray-600 text-sm leading-relaxed">
                                    {{ Str::limit($related->getTranslation('excerpt', $locale), 100) }}
                                </p>
                            @endif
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
