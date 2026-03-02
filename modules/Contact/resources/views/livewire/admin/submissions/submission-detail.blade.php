<div>
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Detail Pesan</h2>
            <p class="mt-1 text-sm text-gray-500">Lihat detail pesan dari {{ $submission->name }}.</p>
        </div>
        <a href="{{ route('admin.submissions.index') }}"
            class="inline-flex items-center px-4 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar
        </a>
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Message Content --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Message Card --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ $submission->subject ?? 'Tanpa Subjek' }}
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Diterima pada {{ $submission->created_at->format('d M Y, H:i') }}
                    </p>
                </div>
                <div class="px-6 py-5">
                    <div class="prose prose-sm max-w-none text-gray-700">
                        {!! nl2br(e($submission->message)) !!}
                    </div>
                </div>
            </div>

            {{-- Admin Notes --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">Catatan Admin</h3>
                </div>
                <div class="px-6 py-5">
                    <textarea wire:model="notes" rows="4"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="Tambahkan catatan internal..."></textarea>
                    <div class="mt-3 flex justify-end">
                        <button wire:click="saveNotes"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Simpan Catatan
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Submission Info --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">Informasi Pengirim</h3>
                </div>
                <div class="px-6 py-5 space-y-4">
                    {{-- Name --}}
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $submission->name }}</dd>
                    </div>
                    {{-- Email --}}
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Email</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <a href="mailto:{{ $submission->email }}" class="text-blue-600 hover:text-blue-800">
                                {{ $submission->email }}
                            </a>
                        </dd>
                    </div>
                    {{-- Phone --}}
                    @if($submission->phone)
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Telepon</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                <a href="tel:{{ $submission->phone }}" class="text-blue-600 hover:text-blue-800">
                                    {{ $submission->phone }}
                                </a>
                            </dd>
                        </div>
                    @endif
                    {{-- Source Page --}}
                    @if($submission->source_page)
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Halaman Sumber</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $submission->source_page }}</dd>
                        </div>
                    @endif
                    {{-- IP Address --}}
                    @if($submission->ip_address)
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat IP</dt>
                            <dd class="mt-1 text-sm text-gray-500 font-mono text-xs">{{ $submission->ip_address }}</dd>
                        </div>
                    @endif
                    {{-- User Agent --}}
                    @if($submission->user_agent)
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">User Agent</dt>
                            <dd class="mt-1 text-xs text-gray-500 break-all">{{ $submission->user_agent }}</dd>
                        </div>
                    @endif
                    {{-- Replied At --}}
                    @if($submission->replied_at)
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Dibalas Pada</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $submission->replied_at->format('d M Y, H:i') }}</dd>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Status & Actions --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <h3 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">Status & Aksi</h3>
                </div>
                <div class="px-6 py-5 space-y-4">
                    {{-- Current Status Badge --}}
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2">Status Saat Ini</dt>
                        <dd>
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
                        </dd>
                    </div>

                    {{-- Status Update --}}
                    <div>
                        <label for="status" class="block text-xs font-medium text-gray-500 uppercase tracking-wider mb-2">Ubah Status</label>
                        <div class="flex gap-2">
                            <select wire:model="status" id="status"
                                class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                <option value="new">Baru</option>
                                <option value="read">Dibaca</option>
                                <option value="replied">Dibalas</option>
                                <option value="archived">Diarsipkan</option>
                            </select>
                            <button wire:click="updateStatus"
                                class="inline-flex items-center px-3 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                                Simpan
                            </button>
                        </div>
                    </div>

                    {{-- Quick Actions --}}
                    <div class="pt-4 border-t border-gray-200 space-y-2">
                        @if($submission->status !== 'replied')
                            <button wire:click="markAsReplied"
                                class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                                </svg>
                                Tandai Sudah Dibalas
                            </button>
                        @endif

                        <a href="mailto:{{ $submission->email }}?subject=Re: {{ $submission->subject ?? 'Pesan dari Website' }}"
                            class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            Balas via Email
                        </a>

                        <button wire:click="delete"
                            wire:confirm="Yakin ingin menghapus pesan ini?"
                            class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Hapus Pesan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
