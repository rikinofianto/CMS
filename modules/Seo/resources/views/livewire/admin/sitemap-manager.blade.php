<div>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Sitemap</h2>
        <p class="mt-1 text-sm text-gray-500">Generate dan kelola sitemap XML untuk mesin pencari.</p>
    </div>

    @include('core::components.flash-messages')

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="p-6 space-y-6">
            {{-- Sitemap Info --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs font-medium text-gray-500 uppercase">Status</p>
                    <p class="mt-1 text-sm font-semibold {{ $lastGenerated ? 'text-green-600' : 'text-yellow-600' }}">
                        {{ $lastGenerated ? 'Tersedia' : 'Belum di-generate' }}
                    </p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs font-medium text-gray-500 uppercase">Terakhir Generate</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ $lastGenerated ?? '-' }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-xs font-medium text-gray-500 uppercase">Ukuran File</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900">
                        {{ $fileSize ? number_format($fileSize / 1024, 1) . ' KB' : '-' }}
                    </p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                <button wire:click="generate" wire:loading.attr="disabled"
                    class="inline-flex items-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors disabled:opacity-50">
                    <svg wire:loading.remove wire:target="generate" class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <svg wire:loading wire:target="generate" class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    Generate Sitemap
                </button>

                @if($lastGenerated)
                    <a href="{{ url('sitemap.xml') }}" target="_blank"
                        class="inline-flex items-center px-4 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Lihat Sitemap
                    </a>
                @endif
            </div>

            {{-- Output --}}
            @if($output)
                <div class="bg-gray-900 rounded-lg p-4">
                    <pre class="text-sm text-green-400 whitespace-pre-wrap font-mono">{{ $output }}</pre>
                </div>
            @endif
        </div>
    </div>
</div>
