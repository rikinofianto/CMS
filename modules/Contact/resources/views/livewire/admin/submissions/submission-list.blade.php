<div>
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Pesan Masuk</h2>
            <p class="mt-1 text-sm text-gray-500">Kelola semua pesan yang masuk dari formulir kontak.</p>
        </div>
        @if($newCount > 0)
            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                {{ $newCount }} pesan baru
            </span>
        @endif
    </div>

    {{-- Flash Messages --}}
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

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
            x-transition class="mb-6 rounded-lg bg-red-50 p-4 border border-red-200">
            <div class="flex items-center">
                <svg class="h-5 w-5 text-red-400 mr-3" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
        <div class="p-4 flex flex-col gap-4">
            {{-- Status Tabs --}}
            <div class="flex flex-wrap gap-2 border-b border-gray-200 pb-4">
                <button wire:click="$set('status', 'all')"
                    class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ $status === 'all' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    Semua
                </button>
                <button wire:click="$set('status', 'new')"
                    class="px-4 py-2 text-sm font-medium rounded-lg transition-colors inline-flex items-center {{ $status === 'new' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    Baru
                    @if($newCount > 0)
                        <span class="ml-1.5 inline-flex items-center justify-center w-5 h-5 text-xs font-bold rounded-full {{ $status === 'new' ? 'bg-white text-blue-600' : 'bg-blue-100 text-blue-800' }}">{{ $newCount }}</span>
                    @endif
                </button>
                <button wire:click="$set('status', 'read')"
                    class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ $status === 'read' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    Dibaca
                </button>
                <button wire:click="$set('status', 'replied')"
                    class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ $status === 'replied' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    Dibalas
                </button>
                <button wire:click="$set('status', 'archived')"
                    class="px-4 py-2 text-sm font-medium rounded-lg transition-colors {{ $status === 'archived' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    Diarsipkan
                </button>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 items-center justify-between">
                {{-- Search --}}
                <div class="relative w-full sm:w-80">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" wire:model.live.debounce.300ms="search"
                        class="w-full pl-10 rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="Cari nama, email, atau subjek...">
                </div>

                <div class="flex items-center gap-4">
                    {{-- Bulk Actions --}}
                    @if(count($selected) > 0)
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-600">{{ count($selected) }} dipilih</span>
                            <button wire:click="bulkMarkAsRead"
                                class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                Tandai Dibaca
                            </button>
                            <button wire:click="bulkDelete"
                                wire:confirm="Yakin ingin menghapus pesan yang dipilih?"
                                class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 text-xs font-medium rounded-lg hover:bg-red-200 transition-colors">
                                Hapus
                            </button>
                        </div>
                    @endif

                    {{-- Trash Toggle --}}
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model.live="showTrashed" class="sr-only peer">
                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        <span class="ml-2 text-sm text-gray-600">Tampilkan Terhapus</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        @if(!$showTrashed)
                            <th class="px-6 py-3 text-left">
                                <input type="checkbox" wire:model.live="selectAll"
                                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                            </th>
                        @endif
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subjek</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($submissions as $submission)
                        <tr class="hover:bg-gray-50 transition-colors {{ $submission->status === 'new' ? 'bg-blue-50/30' : '' }}">
                            @if(!$showTrashed)
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <input type="checkbox" wire:model.live="selected" value="{{ $submission->id }}"
                                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                </td>
                            @endif
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    @if($submission->status === 'new')
                                        <span class="w-2 h-2 bg-blue-500 rounded-full mr-2 flex-shrink-0"></span>
                                    @endif
                                    <span class="text-sm font-medium text-gray-900">{{ $submission->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $submission->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $submission->subject ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @switch($submission->status)
                                    @case('new')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            Baru
                                        </span>
                                        @break
                                    @case('read')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Dibaca
                                        </span>
                                        @break
                                    @case('replied')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Dibalas
                                        </span>
                                        @break
                                    @case('archived')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Diarsipkan
                                        </span>
                                        @break
                                @endswitch
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $submission->created_at->format('d M Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                @if($showTrashed)
                                    <button wire:click="restore({{ $submission->id }})"
                                        wire:confirm="Yakin ingin memulihkan pesan ini?"
                                        class="text-blue-600 hover:text-blue-800 font-medium mr-3">
                                        Pulihkan
                                    </button>
                                    <button wire:click="forceDelete({{ $submission->id }})"
                                        wire:confirm="Yakin ingin menghapus permanen? Data tidak dapat dikembalikan."
                                        class="text-red-600 hover:text-red-800 font-medium">
                                        Hapus Permanen
                                    </button>
                                @else
                                    <a href="{{ route('admin.submissions.show', $submission->id) }}"
                                        class="text-blue-600 hover:text-blue-800 font-medium mr-3">
                                        Lihat
                                    </a>
                                    @if($submission->status === 'new')
                                        <button wire:click="markAsRead({{ $submission->id }})"
                                            class="text-gray-600 hover:text-gray-800 font-medium mr-3">
                                            Tandai Dibaca
                                        </button>
                                    @endif
                                    <button wire:click="delete({{ $submission->id }})"
                                        wire:confirm="Yakin ingin menghapus pesan ini?"
                                        class="text-red-600 hover:text-red-800 font-medium">
                                        Hapus
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $showTrashed ? 6 : 7 }}" class="px-6 py-12 text-center">
                                <svg class="mx-auto w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <p class="mt-3 text-sm text-gray-500">
                                    @if($showTrashed)
                                        Tidak ada pesan yang terhapus.
                                    @elseif($search)
                                        Tidak ada pesan yang cocok dengan pencarian "{{ $search }}".
                                    @elseif($status !== 'all')
                                        Tidak ada pesan dengan status ini.
                                    @else
                                        Belum ada pesan masuk.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($submissions->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $submissions->links() }}
            </div>
        @endif
    </div>
</div>
