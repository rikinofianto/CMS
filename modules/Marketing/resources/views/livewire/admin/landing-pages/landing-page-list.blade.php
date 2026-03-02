<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Landing Pages</h2>
            <p class="mt-1 text-sm text-gray-500">Buat dan kelola landing page dengan block builder.</p>
        </div>
        <a href="{{ route('admin.landing-pages.create') }}"
            class="inline-flex items-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Landing Page
        </a>
    </div>

    @include('core::components.flash-messages')

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
        <div class="p-4 flex flex-col sm:flex-row gap-4 items-center justify-between">
            <div class="relative w-full sm:w-80">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" class="w-full pl-10 rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Cari landing page...">
            </div>
            <label class="inline-flex items-center cursor-pointer">
                <input type="checkbox" wire:model.live="showTrashed" class="sr-only peer">
                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                <span class="ml-2 text-sm text-gray-600">Tampilkan Terhapus</span>
            </label>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($pages as $page)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-5">
                    <div class="flex items-center justify-between mb-3">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $page->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $page->is_active ? 'Aktif' : 'Draft' }}
                        </span>
                        <span class="text-xs text-gray-400">{{ count($page->blocks ?? []) }} block</span>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-900 mb-1">{{ $page->getTranslation('title', 'id', false) }}</h3>
                    <p class="text-xs text-gray-500 font-mono mb-3">/{{ $page->slug }}</p>
                    @if($page->published_at)
                        <p class="text-xs text-gray-400">Publish: {{ $page->published_at->format('d M Y H:i') }}</p>
                    @endif
                </div>
                <div class="px-5 py-3 bg-gray-50 border-t border-gray-200 flex items-center justify-between">
                    @if($showTrashed)
                        <button wire:click="restore({{ $page->id }})" wire:confirm="Pulihkan?" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Pulihkan</button>
                        <button wire:click="forceDelete({{ $page->id }})" wire:confirm="Hapus permanen?" class="text-red-600 hover:text-red-800 text-sm font-medium">Hapus Permanen</button>
                    @else
                        <a href="{{ route('admin.landing-pages.edit', $page->id) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                        <div class="flex items-center gap-3">
                            <button wire:click="toggleActive({{ $page->id }})" class="text-gray-500 hover:text-gray-700 text-sm">
                                {{ $page->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                            <button wire:click="delete({{ $page->id }})" wire:confirm="Hapus landing page ini?" class="text-red-600 hover:text-red-800 text-sm font-medium">Hapus</button>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
                <svg class="mx-auto w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <p class="mt-3 text-sm text-gray-500">Belum ada landing page. Buat yang pertama!</p>
            </div>
        @endforelse
    </div>

    @if($pages->hasPages())
        <div class="mt-6">{{ $pages->links() }}</div>
    @endif
</div>
