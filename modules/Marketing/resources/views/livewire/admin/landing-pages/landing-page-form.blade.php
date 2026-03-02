<div>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">{{ $pageId ? 'Edit Landing Page' : 'Buat Landing Page' }}</h2>
        <p class="mt-1 text-sm text-gray-500">Bangun landing page dengan template blocks.</p>
    </div>

    @include('core::components.flash-messages')

    <form wire:submit="save" class="space-y-6">
        {{-- Basic Info --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Judul</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Bahasa Indonesia</label>
                        <input type="text" wire:model="title.id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Judul landing page">
                        @error('title.id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">English</label>
                        <input type="text" wire:model="title.en" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Landing page title">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                    <input type="text" wire:model="slug" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm font-mono" placeholder="landing-page-slug">
                    @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Publish</label>
                    <input type="datetime-local" wire:model="published_at" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>
                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="is_active" class="sr-only peer">
                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        <span class="ml-3 text-sm font-medium text-gray-700">Aktif</span>
                    </label>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Bahasa Indonesia</label>
                        <textarea wire:model="description.id" rows="2" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Deskripsi singkat"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">English</label>
                        <textarea wire:model="description.en" rows="2" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Short description"></textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Block Builder --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-900">Content Blocks ({{ count($blocks) }})</h3>
            </div>

            <div class="p-6 space-y-4">
                {{-- Block List --}}
                @foreach($blocks as $index => $block)
                    <div class="border border-gray-200 rounded-lg" x-data="{ open: false }">
                        <div class="px-4 py-3 bg-gray-50 rounded-t-lg flex items-center justify-between cursor-pointer" @click="open = !open">
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-mono text-gray-400">#{{ $index + 1 }}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">{{ $block['title'] ?? $block['type'] }}</span>
                                <span class="text-xs text-gray-500">{{ ucfirst($block['type']) }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" wire:click="moveBlockUp({{ $index }})" class="p-1 text-gray-400 hover:text-gray-600" title="Naik" @click.stop>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
                                </button>
                                <button type="button" wire:click="moveBlockDown({{ $index }})" class="p-1 text-gray-400 hover:text-gray-600" title="Turun" @click.stop>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <button type="button" wire:click="removeBlock({{ $index }})" wire:confirm="Hapus block ini?" class="p-1 text-red-400 hover:text-red-600" title="Hapus" @click.stop>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                                <svg class="w-4 h-4 text-gray-400 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                        <div x-show="open" x-collapse class="p-4 space-y-4">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Konten (ID)</label>
                                    <textarea wire:model="blocks.{{ $index }}.content.id" rows="4" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Konten block..."></textarea>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Konten (EN)</label>
                                    <textarea wire:model="blocks.{{ $index }}.content.en" rows="4" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Block content..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                @if(count($blocks) === 0)
                    <div class="text-center py-8">
                        <svg class="mx-auto w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">Belum ada block. Tambahkan dari opsi di bawah.</p>
                    </div>
                @endif

                {{-- Add Block --}}
                <div class="border-2 border-dashed border-gray-200 rounded-lg p-4">
                    <p class="text-xs font-medium text-gray-500 uppercase mb-3">Tambah Block</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($blockTypeOptions as $type => $label)
                            <button type="button" wire:click="addBlock('{{ $type }}')"
                                class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-700 text-xs font-medium rounded-lg hover:bg-blue-50 hover:text-blue-700 transition-colors">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3">
            <button type="submit" class="inline-flex items-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ $pageId ? 'Perbarui' : 'Simpan' }}
            </button>
            <a href="{{ route('admin.landing-pages.index') }}" class="inline-flex items-center px-4 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">Batal</a>
        </div>
    </form>
</div>
