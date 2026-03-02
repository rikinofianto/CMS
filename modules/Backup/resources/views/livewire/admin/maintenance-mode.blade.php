<div>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Mode Maintenance</h2>
        <p class="mt-1 text-sm text-gray-500">Aktifkan mode maintenance untuk sementara menonaktifkan akses publik.</p>
    </div>

    @include('core::components.flash-messages')

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Status Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-sm font-semibold text-gray-900">Status Saat Ini</h3>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $isDown ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                        {{ $isDown ? 'Maintenance Aktif' : 'Online' }}
                    </span>
                </div>

                <div class="flex items-center justify-center py-8">
                    @if($isDown)
                        <div class="text-center">
                            <svg class="mx-auto w-16 h-16 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.834-1.964-.834-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                            <p class="mt-3 text-sm text-red-600 font-medium">Situs sedang dalam mode maintenance</p>
                            <p class="mt-1 text-xs text-gray-500">Pengunjung akan melihat halaman 503</p>
                        </div>
                    @else
                        <div class="text-center">
                            <svg class="mx-auto w-16 h-16 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="mt-3 text-sm text-green-600 font-medium">Situs berjalan normal</p>
                            <p class="mt-1 text-xs text-gray-500">Semua pengunjung dapat mengakses situs</p>
                        </div>
                    @endif
                </div>

                <button wire:click="toggleMaintenance" wire:confirm="{{ $isDown ? 'Yakin ingin menonaktifkan mode maintenance?' : 'Yakin ingin mengaktifkan mode maintenance? Situs tidak akan bisa diakses publik.' }}"
                    class="w-full inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors {{ $isDown ? 'bg-green-600 text-white hover:bg-green-700' : 'bg-red-600 text-white hover:bg-red-700' }}">
                    {{ $isDown ? 'Nonaktifkan Maintenance' : 'Aktifkan Maintenance' }}
                </button>
            </div>
        </div>

        {{-- Settings Card --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-900">Pengaturan Maintenance</h3>
            </div>
            <form wire:submit="saveSettings" class="p-6 space-y-6">
                <div>
                    <label for="secret" class="block text-sm font-medium text-gray-700 mb-1">Secret Token (Bypass)</label>
                    <input type="text" id="secret" wire:model="secret"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm font-mono"
                        placeholder="my-secret-token">
                    <p class="mt-1 text-xs text-gray-500">Gunakan URL <code>{{ url('/') }}/{secret}</code> untuk bypass maintenance</p>
                </div>

                <div>
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-1">Pesan Maintenance</label>
                    <textarea id="message" wire:model="message" rows="4"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="Pesan yang ditampilkan saat maintenance"></textarea>
                </div>

                <button type="submit"
                    class="inline-flex items-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Pengaturan
                </button>
            </form>
        </div>
    </div>
</div>
