<div>
    {{-- Page Header --}}
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Pengaturan Umum</h2>
        <p class="mt-1 text-sm text-gray-500">Kelola pengaturan dasar website Anda.</p>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
            x-transition class="mb-6 rounded-lg bg-green-50 p-4 border border-green-200">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-green-400 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <form wire:submit="save">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Informasi Website</h3>
            </div>
            <div class="p-6 space-y-6">
                {{-- Site Name --}}
                <div>
                    <label for="siteName" class="block text-sm font-medium text-gray-700 mb-1">Nama Website</label>
                    <input type="text" id="siteName" wire:model="siteName"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="Nama website Anda">
                    @error('siteName')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tagline --}}
                <div>
                    <label for="tagline" class="block text-sm font-medium text-gray-700 mb-1">Tagline</label>
                    <input type="text" id="tagline" wire:model="tagline"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="Deskripsi singkat website">
                    @error('tagline')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Footer Text --}}
                <div>
                    <label for="footerText" class="block text-sm font-medium text-gray-700 mb-1">Teks Footer</label>
                    <textarea id="footerText" wire:model="footerText" rows="3"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="Teks yang tampil di bagian footer"></textarea>
                    @error('footerText')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Maintenance Mode --}}
        <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Mode Pemeliharaan</h3>
            </div>
            <div class="p-6 space-y-6">
                {{-- Maintenance Toggle --}}
                <div class="flex items-center justify-between">
                    <div>
                        <label for="maintenanceMode" class="text-sm font-medium text-gray-700">Aktifkan Mode Pemeliharaan</label>
                        <p class="text-sm text-gray-500">Website tidak dapat diakses pengunjung saat mode ini aktif.</p>
                    </div>
                    <button type="button" wire:click="$toggle('maintenanceMode')"
                        class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 {{ $maintenanceMode ? 'bg-blue-600' : 'bg-gray-200' }}"
                        role="switch" aria-checked="{{ $maintenanceMode ? 'true' : 'false' }}">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $maintenanceMode ? 'translate-x-5' : 'translate-x-0' }}"></span>
                    </button>
                </div>

                {{-- Maintenance Message --}}
                @if($maintenanceMode)
                    <div>
                        <label for="maintenanceMessage" class="block text-sm font-medium text-gray-700 mb-1">Pesan Pemeliharaan</label>
                        <textarea id="maintenanceMessage" wire:model="maintenanceMessage" rows="3"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                            placeholder="Pesan yang ditampilkan kepada pengunjung"></textarea>
                        @error('maintenanceMessage')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endif
            </div>
        </div>

        {{-- Save Button --}}
        <div class="mt-6 flex justify-end">
            <button type="submit"
                class="inline-flex items-center px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                wire:loading.attr="disabled">
                <svg wire:loading wire:target="save" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span wire:loading.remove wire:target="save">Simpan Pengaturan</span>
                <span wire:loading wire:target="save">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>
