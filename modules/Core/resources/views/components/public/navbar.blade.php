<header x-data="{ mobileOpen: false, scrolled: false }"
    @scroll.window="scrolled = window.scrollY > 20"
    :class="scrolled ? 'bg-white/95 backdrop-blur-md shadow-sm' : 'bg-transparent'"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            {{-- Logo --}}
            <a href="{{ url(app()->getLocale()) }}" class="flex items-center space-x-2">
                @if($logo ?? false)
                    <img src="{{ $logo }}" alt="{{ $siteName }}" class="h-10">
                @else
                    <div class="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.504 1.132a1 1 0 01.992 0l7 4A1 1 0 0118 6v8a1 1 0 01-.504.868l-7 4a1 1 0 01-.992 0l-7-4A1 1 0 012 14V6a1 1 0 01.504-.868l7-4z"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold" :class="scrolled ? 'text-gray-900' : 'text-white'">{{ $siteName }}</span>
                @endif
            </a>

            {{-- Desktop menu --}}
            @php $locale = app()->getLocale(); @endphp
            <div class="hidden lg:flex items-center space-x-8">
                <a href="{{ url($locale) }}" class="text-sm font-medium transition-colors duration-200"
                    :class="scrolled ? 'text-gray-700 hover:text-primary-600' : 'text-white/90 hover:text-white'">
                    {{ __('cms.home') }}
                </a>
                <a href="{{ url($locale . '/about') }}" class="text-sm font-medium transition-colors duration-200"
                    :class="scrolled ? 'text-gray-700 hover:text-primary-600' : 'text-white/90 hover:text-white'">
                    {{ __('cms.about') }}
                </a>
                <a href="{{ url($locale . '/services') }}" class="text-sm font-medium transition-colors duration-200"
                    :class="scrolled ? 'text-gray-700 hover:text-primary-600' : 'text-white/90 hover:text-white'">
                    {{ __('cms.services') }}
                </a>
                <a href="{{ url($locale . '/portfolio') }}" class="text-sm font-medium transition-colors duration-200"
                    :class="scrolled ? 'text-gray-700 hover:text-primary-600' : 'text-white/90 hover:text-white'">
                    {{ __('cms.portfolio') }}
                </a>
                <a href="{{ url($locale . '/blog') }}" class="text-sm font-medium transition-colors duration-200"
                    :class="scrolled ? 'text-gray-700 hover:text-primary-600' : 'text-white/90 hover:text-white'">
                    {{ __('cms.blog') }}
                </a>
                <a href="{{ url($locale . '/contact') }}"
                    class="inline-flex items-center px-5 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700 transition-colors duration-200 shadow-lg shadow-primary-600/25">
                    {{ __('cms.contact') }}
                </a>

                {{-- Language switcher --}}
                <div x-data="{ langOpen: false }" class="relative">
                    <button @click="langOpen = !langOpen" class="flex items-center space-x-1 text-sm font-medium"
                        :class="scrolled ? 'text-gray-600' : 'text-white/80'">
                        <span class="uppercase">{{ $locale }}</span>
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </button>
                    <div x-show="langOpen" @click.away="langOpen = false" x-transition
                        class="absolute right-0 mt-2 w-32 bg-white rounded-lg shadow-lg border border-gray-200 py-1">
                        <a href="{{ url('id/' . request()->segment(2)) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 {{ $locale === 'id' ? 'font-semibold text-primary-600' : '' }}">
                            🇮🇩 Indonesia
                        </a>
                        <a href="{{ url('en/' . request()->segment(2)) }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 {{ $locale === 'en' ? 'font-semibold text-primary-600' : '' }}">
                            🇬🇧 English
                        </a>
                    </div>
                </div>
            </div>

            {{-- Mobile menu button --}}
            <button @click="mobileOpen = !mobileOpen" class="lg:hidden"
                :class="scrolled ? 'text-gray-700' : 'text-white'">
                <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile menu --}}
        <div x-show="mobileOpen" x-collapse class="lg:hidden border-t border-gray-200 bg-white rounded-b-2xl shadow-lg">
            <div class="px-4 py-4 space-y-2">
                <a href="{{ url($locale) }}" class="block px-4 py-2.5 text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg text-sm font-medium">{{ __('cms.home') }}</a>
                <a href="{{ url($locale . '/about') }}" class="block px-4 py-2.5 text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg text-sm font-medium">{{ __('cms.about') }}</a>
                <a href="{{ url($locale . '/services') }}" class="block px-4 py-2.5 text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg text-sm font-medium">{{ __('cms.services') }}</a>
                <a href="{{ url($locale . '/portfolio') }}" class="block px-4 py-2.5 text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg text-sm font-medium">{{ __('cms.portfolio') }}</a>
                <a href="{{ url($locale . '/blog') }}" class="block px-4 py-2.5 text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg text-sm font-medium">{{ __('cms.blog') }}</a>
                <a href="{{ url($locale . '/contact') }}" class="block px-4 py-2.5 bg-primary-600 text-white rounded-lg text-sm font-medium text-center mt-2">{{ __('cms.contact') }}</a>
                <div class="flex items-center space-x-2 pt-2 border-t border-gray-100 mt-2">
                    <a href="{{ url('id/' . request()->segment(2)) }}" class="flex-1 text-center py-2 text-sm rounded-lg {{ $locale === 'id' ? 'bg-primary-100 text-primary-700 font-semibold' : 'text-gray-500' }}">🇮🇩 ID</a>
                    <a href="{{ url('en/' . request()->segment(2)) }}" class="flex-1 text-center py-2 text-sm rounded-lg {{ $locale === 'en' ? 'bg-primary-100 text-primary-700 font-semibold' : 'text-gray-500' }}">🇬🇧 EN</a>
                </div>
            </div>
        </div>
    </nav>
</header>
