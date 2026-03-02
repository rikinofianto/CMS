<div>
    @php $locale = app()->getLocale(); @endphp

    @foreach($page->blocks ?? [] as $block)
        @switch($block['type'])
            @case('hero')
                <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <div class="prose prose-invert max-w-3xl mx-auto">
                            {!! $block['content'][$locale] ?? $block['content']['id'] ?? '' !!}
                        </div>
                    </div>
                </section>
                @break

            @case('features')
                <section class="py-16 bg-white">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="prose max-w-none">
                            {!! $block['content'][$locale] ?? $block['content']['id'] ?? '' !!}
                        </div>
                    </div>
                </section>
                @break

            @case('testimonials')
                <section class="py-16 bg-gray-50">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="prose max-w-none">
                            {!! $block['content'][$locale] ?? $block['content']['id'] ?? '' !!}
                        </div>
                    </div>
                </section>
                @break

            @case('pricing')
                <section class="py-16 bg-white">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="prose max-w-none">
                            {!! $block['content'][$locale] ?? $block['content']['id'] ?? '' !!}
                        </div>
                    </div>
                </section>
                @break

            @case('cta')
                <section class="py-16 bg-blue-600 text-white">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <div class="prose prose-invert max-w-3xl mx-auto">
                            {!! $block['content'][$locale] ?? $block['content']['id'] ?? '' !!}
                        </div>
                    </div>
                </section>
                @break

            @case('faq')
                <section class="py-16 bg-gray-50">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="prose max-w-none">
                            {!! $block['content'][$locale] ?? $block['content']['id'] ?? '' !!}
                        </div>
                    </div>
                </section>
                @break

            @case('gallery')
                <section class="py-16 bg-white">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="prose max-w-none">
                            {!! $block['content'][$locale] ?? $block['content']['id'] ?? '' !!}
                        </div>
                    </div>
                </section>
                @break

            @case('contact_form')
                <section class="py-16 bg-gray-50">
                    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="prose max-w-none mb-8">
                            {!! $block['content'][$locale] ?? $block['content']['id'] ?? '' !!}
                        </div>
                    </div>
                </section>
                @break

            @default
                <section class="py-16">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="prose max-w-none">
                            {!! $block['content'][$locale] ?? $block['content']['id'] ?? '' !!}
                        </div>
                    </div>
                </section>
        @endswitch
    @endforeach
</div>
