<div>
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Media Manager</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola semua file dan gambar</p>
        </div>
        <button wire:click="$set('showUploadModal', true)" class="btn-primary">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
            </svg>
            Upload File
        </button>
    </div>

    {{-- Filters --}}
    <div class="card p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari file..."
                    class="form-input w-full">
            </div>
            <select wire:model.live="filterType" class="form-input w-auto">
                <option value="">Semua Tipe</option>
                <option value="image">Gambar</option>
                <option value="application/pdf">PDF</option>
                <option value="video">Video</option>
            </select>
            <div class="flex items-center space-x-2">
                <button wire:click="$set('viewMode', 'grid')"
                    class="p-2 rounded-lg {{ $viewMode === 'grid' ? 'bg-primary-100 text-primary-600' : 'text-gray-400 hover:text-gray-600' }}">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                </button>
                <button wire:click="$set('viewMode', 'list')"
                    class="p-2 rounded-lg {{ $viewMode === 'list' ? 'bg-primary-100 text-primary-600' : 'text-gray-400 hover:text-gray-600' }}">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Media Grid --}}
    @if($viewMode === 'grid')
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @forelse($mediaItems as $item)
                <div wire:click="selectMedia({{ $item->id }})"
                    class="card cursor-pointer hover:ring-2 hover:ring-primary-500 transition-all duration-200 group {{ $selectedMediaId === $item->id ? 'ring-2 ring-primary-500' : '' }}">
                    <div class="aspect-square bg-gray-100 flex items-center justify-center overflow-hidden">
                        @if(str_starts_with($item->mime_type, 'image'))
                            <img src="{{ $item->getUrl() }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                        @endif
                    </div>
                    <div class="p-2">
                        <p class="text-xs text-gray-700 truncate font-medium">{{ $item->file_name }}</p>
                        <p class="text-xs text-gray-400">{{ $item->human_readable_size }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-gray-500">Belum ada file yang diupload</p>
                    <button wire:click="$set('showUploadModal', true)" class="btn-primary mt-4 btn-sm">Upload File Pertama</button>
                </div>
            @endforelse
        </div>
    @else
        {{-- List View --}}
        <div class="card overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">File</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipe</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ukuran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($mediaItems as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded bg-gray-100 flex items-center justify-center overflow-hidden mr-3">
                                        @if(str_starts_with($item->mime_type, 'image'))
                                            <img src="{{ $item->getUrl() }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <span class="text-sm font-medium text-gray-900">{{ $item->file_name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $item->mime_type }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $item->human_readable_size }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $item->created_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <button wire:click="selectMedia({{ $item->id }})" class="text-primary-600 hover:text-primary-800 text-sm font-medium">Detail</button>
                                <button wire:click="deleteMedia({{ $item->id }})" wire:confirm="Yakin ingin menghapus file ini?" class="text-red-600 hover:text-red-800 text-sm font-medium ml-3">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada file</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $mediaItems->links() }}
    </div>

    {{-- Upload Modal --}}
    @if($showUploadModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" x-data x-init="document.body.classList.add('overflow-hidden')" x-on:remove="document.body.classList.remove('overflow-hidden')">
            <div class="fixed inset-0 bg-gray-500/75" wire:click="$set('showUploadModal', false)"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative bg-white rounded-xl shadow-xl max-w-lg w-full p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Upload File</h3>

                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                        <input type="file" wire:model="uploads" multiple class="hidden" id="file-upload">
                        <label for="file-upload" class="cursor-pointer">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <p class="text-sm text-gray-600">Klik untuk pilih file atau drag & drop</p>
                            <p class="text-xs text-gray-400 mt-1">Maksimal 10MB per file</p>
                        </label>
                    </div>

                    @if(count($uploads) > 0)
                        <div class="mt-4 space-y-2">
                            @foreach($uploads as $file)
                                <div class="flex items-center justify-between bg-gray-50 rounded-lg px-3 py-2">
                                    <span class="text-sm text-gray-700 truncate">{{ $file->getClientOriginalName() }}</span>
                                    <span class="text-xs text-gray-400">{{ number_format($file->getSize() / 1024, 1) }} KB</span>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div wire:loading wire:target="uploads" class="mt-4">
                        <div class="flex items-center space-x-2 text-primary-600">
                            <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            <span class="text-sm">Mengupload...</span>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button wire:click="$set('showUploadModal', false)" class="btn-secondary">Batal</button>
                        <button wire:click="uploadFiles" class="btn-primary" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="uploadFiles">Upload</span>
                            <span wire:loading wire:target="uploadFiles">Mengupload...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Detail Modal --}}
    @if($showDetailModal && $this->selectedMedia)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="fixed inset-0 bg-gray-500/75" wire:click="$set('showDetailModal', false)"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative bg-white rounded-xl shadow-xl max-w-2xl w-full p-6">
                    <div class="flex items-start justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Detail File</h3>
                        <button wire:click="$set('showDetailModal', false)" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-100 rounded-lg flex items-center justify-center p-4">
                            @if(str_starts_with($this->selectedMedia->mime_type, 'image'))
                                <img src="{{ $this->selectedMedia->getUrl() }}" alt="" class="max-w-full max-h-64 object-contain rounded">
                            @else
                                <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            @endif
                        </div>
                        <div class="space-y-3">
                            <div>
                                <span class="text-xs font-medium text-gray-500 uppercase">Nama File</span>
                                <p class="text-sm text-gray-900">{{ $this->selectedMedia->file_name }}</p>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-gray-500 uppercase">Tipe</span>
                                <p class="text-sm text-gray-900">{{ $this->selectedMedia->mime_type }}</p>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-gray-500 uppercase">Ukuran</span>
                                <p class="text-sm text-gray-900">{{ $this->selectedMedia->human_readable_size }}</p>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-gray-500 uppercase">URL</span>
                                <div class="flex items-center space-x-2 mt-1">
                                    <input type="text" value="{{ $this->selectedMedia->getUrl() }}" readonly
                                        class="form-input text-xs flex-1" x-ref="urlInput">
                                    <button @click="$refs.urlInput.select(); document.execCommand('copy')"
                                        class="btn-secondary btn-sm">Salin</button>
                                </div>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-gray-500 uppercase">Diupload</span>
                                <p class="text-sm text-gray-900">{{ $this->selectedMedia->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6 pt-4 border-t">
                        <button wire:click="deleteSelected" wire:confirm="Yakin ingin menghapus file ini secara permanen?"
                            class="btn-danger btn-sm">Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
