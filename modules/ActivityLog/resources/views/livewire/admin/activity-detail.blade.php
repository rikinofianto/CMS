<div>
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('admin.activity-log.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-900">Detail Aktivitas</h2>
            <p class="mt-1 text-sm text-gray-500">Informasi lengkap log aktivitas.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Info Umum --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-900">Informasi Umum</h3>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Deskripsi</p>
                    <p class="mt-1 text-sm text-gray-900">{{ $activity->description }}</p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Event</p>
                        <p class="mt-1">
                            @php
                                $eventColors = [
                                    'created' => 'bg-green-100 text-green-800',
                                    'updated' => 'bg-blue-100 text-blue-800',
                                    'deleted' => 'bg-red-100 text-red-800',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $eventColors[$activity->event] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $activity->event ?? '-' }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Waktu</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $activity->created_at->format('d M Y H:i:s') }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Pengguna</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $activity->causer?->name ?? 'Sistem' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Log Name</p>
                        <p class="mt-1 text-sm text-gray-900">{{ $activity->log_name ?? '-' }}</p>
                    </div>
                </div>
                @if($activity->subject)
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Subject</p>
                        <p class="mt-1 text-sm text-gray-900">
                            {{ class_basename($activity->subject_type) }} #{{ $activity->subject_id }}
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Properties --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-sm font-semibold text-gray-900">Properties</h3>
            </div>
            <div class="p-6">
                @if($activity->properties && $activity->properties->count() > 0)
                    {{-- Attributes (New Values) --}}
                    @if($activity->properties->has('attributes'))
                        <div class="mb-4">
                            <h4 class="text-xs font-semibold text-green-700 uppercase mb-2">Nilai Baru</h4>
                            <div class="bg-green-50 rounded-lg p-3 overflow-x-auto">
                                <pre class="text-xs text-green-800 font-mono">{{ json_encode($activity->properties['attributes'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </div>
                        </div>
                    @endif

                    {{-- Old Values --}}
                    @if($activity->properties->has('old'))
                        <div class="mb-4">
                            <h4 class="text-xs font-semibold text-red-700 uppercase mb-2">Nilai Lama</h4>
                            <div class="bg-red-50 rounded-lg p-3 overflow-x-auto">
                                <pre class="text-xs text-red-800 font-mono">{{ json_encode($activity->properties['old'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </div>
                        </div>
                    @endif

                    {{-- Raw Properties (if no attributes/old) --}}
                    @if(!$activity->properties->has('attributes') && !$activity->properties->has('old'))
                        <div class="bg-gray-50 rounded-lg p-3 overflow-x-auto">
                            <pre class="text-xs text-gray-800 font-mono">{{ json_encode($activity->properties->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    @endif
                @else
                    <p class="text-sm text-gray-500">Tidak ada data properties.</p>
                @endif
            </div>
        </div>
    </div>
</div>
