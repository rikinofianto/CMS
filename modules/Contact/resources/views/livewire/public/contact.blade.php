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
                {{ $page?->getTranslation('title', $locale) ?? __('cms.contact') }}
            </h1>
            @if($page?->getTranslation('subtitle', $locale))
                <p class="text-xl text-blue-100 max-w-2xl mx-auto" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    {{ $page->getTranslation('subtitle', $locale) }}
                </p>
            @endif
        </div>
    </section>

    {{-- Contact Content --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                {{-- Contact Form --}}
                <div x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">
                        {{ __('cms.send_message') }}
                    </h2>
                    <div class="w-12 h-1 bg-blue-600 rounded mb-6"></div>

                    @if($sent)
                        <div class="rounded-2xl bg-green-50 border border-green-200 p-8 text-center">
                            <svg class="mx-auto w-16 h-16 text-green-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <h3 class="text-xl font-bold text-green-800 mb-2">
                                {{ $locale === 'id' ? 'Pesan Terkirim!' : 'Message Sent!' }}
                            </h3>
                            <p class="text-green-600">
                                {{ __('cms.message_sent') }}
                            </p>
                        </div>
                    @else
                        @if($errorMessage)
                            <div class="rounded-xl bg-red-50 border border-red-200 p-4 mb-6">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-sm text-red-700">{{ $errorMessage }}</p>
                                </div>
                            </div>
                        @endif

                        <form wire:submit="send" class="space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ __('cms.name') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" wire:model="name"
                                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors"
                                        placeholder="{{ $locale === 'id' ? 'Nama lengkap Anda' : 'Your full name' }}">
                                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ __('cms.email') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" wire:model="email"
                                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors"
                                        placeholder="email@example.com">
                                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ __('cms.phone') }}
                                    </label>
                                    <input type="text" wire:model="phone"
                                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors"
                                        placeholder="+62 812 3456 7890">
                                    @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ __('cms.subject') }} <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" wire:model="subject"
                                        class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors"
                                        placeholder="{{ $locale === 'id' ? 'Subjek pesan' : 'Message subject' }}">
                                    @error('subject') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('cms.message') }} <span class="text-red-500">*</span>
                                </label>
                                <textarea wire:model="message" rows="5"
                                    class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors"
                                    placeholder="{{ $locale === 'id' ? 'Tulis pesan Anda di sini...' : 'Write your message here...' }}"></textarea>
                                @error('message') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl disabled:opacity-50"
                                wire:loading.attr="disabled">
                                <svg wire:loading wire:target="send" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span wire:loading.remove wire:target="send">
                                    {{ __('cms.send_message') }}
                                </span>
                                <span wire:loading wire:target="send">
                                    {{ $locale === 'id' ? 'Mengirim...' : 'Sending...' }}
                                </span>
                                <svg wire:loading.remove wire:target="send" class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </button>
                        </form>
                    @endif
                </div>

                {{-- Contact Info --}}
                <div x-data x-intersect="$el.classList.add('animate-fade-in-up')" style="animation-delay: 200ms">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">
                        {{ $locale === 'id' ? 'Informasi Kontak' : 'Contact Information' }}
                    </h2>
                    <div class="w-12 h-1 bg-blue-600 rounded mb-6"></div>

                    <div class="space-y-6 mb-8">
                        {{-- Address --}}
                        @if($contactInfo['address'] ?? null)
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-sm font-semibold text-gray-900">{{ __('cms.address') }}</h3>
                                    <p class="text-gray-600 mt-1">{{ $contactInfo['address'] }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- Phone --}}
                        @if($contactInfo['phone'] ?? null)
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-sm font-semibold text-gray-900">{{ __('cms.phone') }}</h3>
                                    <a href="tel:{{ $contactInfo['phone'] }}" class="text-blue-600 hover:text-blue-800 mt-1 block transition-colors">{{ $contactInfo['phone'] }}</a>
                                </div>
                            </div>
                        @endif

                        {{-- Email --}}
                        @if($contactInfo['email'] ?? null)
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-sm font-semibold text-gray-900">{{ __('cms.email') }}</h3>
                                    <a href="mailto:{{ $contactInfo['email'] }}" class="text-blue-600 hover:text-blue-800 mt-1 block transition-colors">{{ $contactInfo['email'] }}</a>
                                </div>
                            </div>
                        @endif

                        {{-- WhatsApp --}}
                        @if($contactInfo['whatsapp'] ?? null)
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-sm font-semibold text-gray-900">WhatsApp</h3>
                                    <a href="https://wa.me/{{ $contactInfo['whatsapp'] }}" target="_blank"
                                        class="text-green-600 hover:text-green-800 mt-1 block transition-colors">{{ $contactInfo['whatsapp'] }}</a>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Social Links --}}
                    @php $hasSocial = collect($socialLinks)->filter()->isNotEmpty(); @endphp
                    @if($hasSocial)
                        <div class="mb-8">
                            <h3 class="text-sm font-semibold text-gray-900 mb-3">{{ $locale === 'id' ? 'Media Sosial' : 'Social Media' }}</h3>
                            <div class="flex space-x-3">
                                @foreach($socialLinks as $platform => $url)
                                    @if($url)
                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                                            class="w-10 h-10 bg-gray-100 hover:bg-blue-100 text-gray-600 hover:text-blue-600 rounded-lg flex items-center justify-center transition-all duration-300">
                                            @include('core::components.public.social-icon', ['platform' => $platform])
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Google Maps --}}
    @if($contactInfo['map_embed'] ?? null)
        <section class="bg-gray-100">
            <div class="w-full h-96">
                <iframe src="{{ $contactInfo['map_embed'] }}"
                    class="w-full h-full border-0"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </section>
    @endif

    {{-- FAQ Section --}}
    @if($faqs->count())
        <section class="py-20 bg-gray-50">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">{{ __('cms.faq') }}</h2>
                    <div class="w-16 h-1 bg-blue-600 rounded mx-auto mb-4"></div>
                    <p class="text-lg text-gray-600">
                        {{ $locale === 'id' ? 'Pertanyaan yang sering diajukan' : 'Frequently asked questions' }}
                    </p>
                </div>
                <div class="space-y-4" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                    @foreach($faqs as $faq)
                        <div x-data="{ open: false }" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                            <button @click="open = !open"
                                class="w-full flex items-center justify-between px-6 py-4 text-left focus:outline-none hover:bg-gray-50 transition-colors">
                                <span class="font-medium text-gray-900 pr-4">{{ $faq->getTranslation('question', $locale) }}</span>
                                <svg :class="open ? 'rotate-180' : ''" class="w-5 h-5 text-gray-500 transition-transform duration-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="open" x-collapse class="px-6 pb-4">
                                <p class="text-gray-600 leading-relaxed">{{ $faq->getTranslation('answer', $locale) }}</p>
                            </div>
                        </div>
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
