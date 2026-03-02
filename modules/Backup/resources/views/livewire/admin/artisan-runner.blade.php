<div>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Artisan Runner</h2>
        <p class="mt-1 text-sm text-gray-500">Jalankan perintah artisan yang diizinkan melalui antarmuka web.</p>
    </div>

    @include('core::components.flash-messages')

    {{-- Command Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        @foreach($commands as $cmd => $label)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 hover:border-blue-300 transition-colors">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-medium text-gray-900">{{ $label }}</h4>
                        <p class="text-xs text-gray-500 font-mono mt-1">php artisan {{ $cmd }}</p>
                    </div>
                    <button wire:click="runCommand('{{ $cmd }}')"
                        wire:loading.attr="disabled"
                        wire:confirm="Yakin ingin menjalankan perintah '{{ $cmd }}'?"
                        class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors disabled:opacity-50">
                        <svg wire:loading.remove wire:target="runCommand('{{ $cmd }}')" class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        </svg>
                        <svg wire:loading wire:target="runCommand('{{ $cmd }}')" class="animate-spin w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Jalankan
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Output Console --}}
    @if($output)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-900">
                    Output
                    @if($lastCommand)
                        <span class="ml-2 text-xs text-gray-500 font-mono">({{ $lastCommand }})</span>
                    @endif
                </h3>
            </div>
            <div class="p-4 bg-gray-900 rounded-b-xl">
                <pre class="text-sm text-green-400 whitespace-pre-wrap font-mono">{{ $output }}</pre>
            </div>
        </div>
    @endif

    {{-- Warning --}}
    <div class="mt-6 bg-yellow-50 rounded-lg p-4 border border-yellow-200">
        <div class="flex">
            <svg class="h-5 w-5 text-yellow-400 mr-3 mt-0.5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h4 class="text-sm font-medium text-yellow-800">Peringatan</h4>
                <p class="mt-1 text-sm text-yellow-700">Hanya Super Admin yang dapat menjalankan perintah artisan. Pastikan Anda memahami efek dari setiap perintah sebelum menjalankannya.</p>
            </div>
        </div>
    </div>
</div>
