<div>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">{{ $popupId ? 'Edit Popup' : 'Tambah Popup' }}</h2>
        <p class="mt-1 text-sm text-gray-500">Konfigurasi popup promosi untuk pengunjung.</p>
    </div>

    @include('core::components.flash-messages')

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <form wire:submit="save" class="p-6 space-y-6">
            {{-- Title --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Judul</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Bahasa Indonesia</label>
                        <input type="text" wire:model="title.id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Judul popup">
                        @error('title.id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">English</label>
                        <input type="text" wire:model="title.en" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Popup title">
                    </div>
                </div>
            </div>

            {{-- Content --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Konten</label>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Bahasa Indonesia</label>
                        <textarea wire:model="content.id" rows="4" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Konten popup (HTML)"></textarea>
                        @error('content.id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">English</label>
                        <textarea wire:model="content.en" rows="4" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Popup content (HTML)"></textarea>
                    </div>
                </div>
            </div>

            {{-- Trigger & Position --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Trigger</label>
                    <select wire:model="trigger_type" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <option value="time">Waktu (detik)</option>
                        <option value="scroll">Scroll (%)</option>
                        <option value="exit_intent">Exit Intent</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Trigger</label>
                    <input type="text" wire:model="trigger_value" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="{{ $trigger_type === 'time' ? 'Detik (cth: 5)' : ($trigger_type === 'scroll' ? 'Persen (cth: 50)' : 'Tidak perlu') }}">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Posisi</label>
                    <select wire:model="position" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <option value="center">Tengah</option>
                        <option value="bottom-right">Kanan Bawah</option>
                        <option value="bottom-left">Kiri Bawah</option>
                        <option value="top">Atas</option>
                    </select>
                </div>
            </div>

            {{-- Schedule --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mulai</label>
                    <input type="datetime-local" wire:model="start_date" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Berakhir</label>
                    <input type="datetime-local" wire:model="end_date" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
            </div>

            {{-- Options --}}
            <div class="flex items-center gap-6">
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="is_active" class="sr-only peer">
                    <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    <span class="ml-3 text-sm font-medium text-gray-700">Aktif</span>
                </label>
                <label class="inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="show_once" class="sr-only peer">
                    <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    <span class="ml-3 text-sm font-medium text-gray-700">Tampilkan Sekali</span>
                </label>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
                <button type="submit" class="inline-flex items-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ $popupId ? 'Perbarui' : 'Simpan' }}
                </button>
                <a href="{{ route('admin.popups.index') }}" class="inline-flex items-center px-4 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
