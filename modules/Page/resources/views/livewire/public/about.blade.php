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
                {{ $page?->getTranslation('title', $locale) ?? __('cms.about') }}
            </h1>
            @if($page?->getTranslation('subtitle', $locale))
                <p class="text-xl text-blue-100 max-w-2xl mx-auto" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    {{ $page->getTranslation('subtitle', $locale) }}
                </p>
            @endif
        </div>
    </section>

    {{-- Vision & Mission (Page Sections) --}}
    @if($page?->sections->count())
        @foreach($page->sections->where('is_active', true) as $section)
            <section class="py-16 {{ $loop->even ? 'bg-white' : 'bg-gray-50' }}">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="max-w-4xl mx-auto" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                        @if($section->getTranslation('title', $locale))
                            <div class="text-center mb-8">
                                <h2 class="text-3xl font-bold text-gray-900 mb-2">
                                    {{ $section->getTranslation('title', $locale) }}
                                </h2>
                                <div class="w-16 h-1 bg-blue-600 rounded mx-auto"></div>
                            </div>
                        @endif
                        @if($section->getTranslation('content', $locale))
                            <div class="prose prose-lg text-gray-600 mx-auto text-center leading-relaxed">
                                {!! nl2br(e($section->getTranslation('content', $locale))) !!}
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endforeach
    @endif

    {{-- About Content --}}
    @if($page?->getTranslation('content', $locale))
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-4xl mx-auto" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <div class="prose prose-lg text-gray-600 mx-auto leading-relaxed">
                        {!! nl2br(e($page->getTranslation('content', $locale))) !!}
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Company Values --}}
    @if($values->count())
        <section class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">{{ __('cms.values') }}</h2>
                    <div class="w-16 h-1 bg-blue-600 rounded mx-auto mb-4"></div>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        {{ $locale === 'id' ? 'Prinsip utama yang menjadi pedoman dalam setiap langkah kami.' : 'Core principles that guide us in every step.' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($values as $index => $value)
                        <div class="bg-white rounded-2xl p-8 text-center hover:shadow-lg transition-all duration-300 hover:-translate-y-1 shadow-sm border border-gray-100"
                            x-data x-intersect="$el.classList.add('animate-fade-in-up')" style="animation-delay: {{ $index * 100 }}ms">
                            @if($value->icon)
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl mb-6 text-2xl">
                                    {{ $value->icon }}
                                </div>
                            @else
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl mb-6">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                                    </svg>
                                </div>
                            @endif
                            <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $value->getTranslation('title', $locale) }}</h3>
                            @if($value->getTranslation('description', $locale))
                                <p class="text-gray-600 leading-relaxed">{{ $value->getTranslation('description', $locale) }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Team Section --}}
    @if($teamMembers->count())
        <section class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">{{ __('cms.our_team') }}</h2>
                    <div class="w-16 h-1 bg-blue-600 rounded mx-auto mb-4"></div>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        {{ $locale === 'id' ? 'Kenali orang-orang hebat di balik kesuksesan kami.' : 'Meet the great people behind our success.' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @foreach($teamMembers as $index => $member)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300 hover:-translate-y-1 group"
                            x-data x-intersect="$el.classList.add('animate-fade-in-up')" style="animation-delay: {{ $index * 100 }}ms">
                            <div class="aspect-square bg-gray-100 overflow-hidden">
                                @if($member->getFirstMediaUrl('photo'))
                                    <img loading="lazy" src="{{ $member->getFirstMediaUrl('photo') }}" alt="{{ $member->getTranslation('name', $locale) }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-100 to-blue-200">
                                        <span class="text-6xl font-bold text-blue-400">{{ substr($member->getTranslation('name', $locale), 0, 1) }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="p-6 text-center">
                                <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $member->getTranslation('name', $locale) }}</h3>
                                @if($member->getTranslation('position', $locale))
                                    <p class="text-blue-600 font-medium text-sm mb-3">{{ $member->getTranslation('position', $locale) }}</p>
                                @endif
                                @if($member->getTranslation('bio', $locale))
                                    <p class="text-gray-500 text-sm leading-relaxed">{{ Str::limit($member->getTranslation('bio', $locale), 120) }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Timeline Section --}}
    @if($timelineEvents->count())
        <section class="py-20 bg-gray-50">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">{{ __('cms.timeline') }}</h2>
                    <div class="w-16 h-1 bg-blue-600 rounded mx-auto mb-4"></div>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        {{ $locale === 'id' ? 'Tonggak sejarah penting dalam perjalanan perusahaan kami.' : 'Key milestones in our company journey.' }}
                    </p>
                </div>

                <div class="relative">
                    {{-- Vertical line --}}
                    <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-blue-200 hidden sm:block"></div>

                    <div class="space-y-12">
                        @foreach($timelineEvents as $index => $event)
                            <div class="relative flex items-start sm:pl-20"
                                x-data x-intersect="$el.classList.add('animate-fade-in-up')" style="animation-delay: {{ $index * 150 }}ms">
                                {{-- Year bubble --}}
                                <div class="hidden sm:flex absolute left-0 items-center justify-center w-16 h-16 bg-blue-600 text-white rounded-full shadow-lg text-sm font-bold z-10">
                                    {{ $event->year }}
                                </div>
                                <div class="bg-white rounded-2xl p-6 sm:p-8 flex-1 shadow-sm border border-gray-100 hover:shadow-md transition-shadow duration-300">
                                    <div class="sm:hidden inline-flex items-center px-3 py-1 bg-blue-600 text-white rounded-full text-sm font-bold mb-3">
                                        {{ $event->year }}
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $event->getTranslation('title', $locale) }}</h3>
                                    @if($event->getTranslation('description', $locale))
                                        <p class="text-gray-600 leading-relaxed">{{ $event->getTranslation('description', $locale) }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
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
