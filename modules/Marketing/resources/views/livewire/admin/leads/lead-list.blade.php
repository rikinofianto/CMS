<div>
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Kelola Leads</h2>
            <p class="mt-1 text-sm text-gray-500">Pipeline CRM untuk mengelola prospek pelanggan.</p>
        </div>
        <a href="{{ route('admin.leads.create') }}"
            class="inline-flex items-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Lead
        </a>
    </div>

    @include('core::components.flash-messages')

    {{-- Stats --}}
    @php
        $statCounts = [
            'new' => \Modules\Marketing\App\Models\Lead::where('status', 'new')->count(),
            'contacted' => \Modules\Marketing\App\Models\Lead::where('status', 'contacted')->count(),
            'qualified' => \Modules\Marketing\App\Models\Lead::where('status', 'qualified')->count(),
            'proposal' => \Modules\Marketing\App\Models\Lead::where('status', 'proposal')->count(),
            'won' => \Modules\Marketing\App\Models\Lead::where('status', 'won')->count(),
        ];
    @endphp
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mb-6">
        @foreach(['new' => 'Baru', 'contacted' => 'Dihubungi', 'qualified' => 'Qualified', 'proposal' => 'Proposal', 'won' => 'Won'] as $key => $label)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 cursor-pointer hover:border-blue-300 transition-colors" wire:click="$set('statusFilter', '{{ $statusFilter === $key ? '' : $key }}')">
                <p class="text-xs font-medium text-gray-500 uppercase">{{ $label }}</p>
                <p class="mt-1 text-2xl font-bold {{ $statusFilter === $key ? 'text-blue-600' : 'text-gray-900' }}">{{ $statCounts[$key] ?? 0 }}</p>
            </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
        <div class="p-4 flex flex-col sm:flex-row gap-4 items-center justify-between">
            <div class="flex flex-col sm:flex-row gap-4 items-center w-full sm:w-auto">
                <div class="relative w-full sm:w-64">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" wire:model.live.debounce.300ms="search" class="w-full pl-10 rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Cari nama, email, perusahaan...">
                </div>
                <select wire:model.live="sourceFilter" class="w-full sm:w-40 rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    <option value="">Semua Sumber</option>
                    <option value="contact_form">Form Kontak</option>
                    <option value="landing_page">Landing Page</option>
                    <option value="manual">Manual</option>
                </select>
            </div>
            <label class="inline-flex items-center cursor-pointer">
                <input type="checkbox" wire:model.live="showTrashed" class="sr-only peer">
                <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                <span class="ml-2 text-sm text-gray-600">Tampilkan Terhapus</span>
            </label>
        </div>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sumber</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($leads as $lead)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $lead->name }}</div>
                                @if($lead->company)
                                    <div class="text-xs text-gray-500">{{ $lead->company }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                @if($lead->email)<div>{{ $lead->email }}</div>@endif
                                @if($lead->phone)<div>{{ $lead->phone }}</div>@endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                @php $sourceLabels = ['contact_form' => 'Form Kontak', 'landing_page' => 'Landing Page', 'manual' => 'Manual']; @endphp
                                {{ $sourceLabels[$lead->source] ?? $lead->source }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'new' => 'bg-blue-100 text-blue-800',
                                        'contacted' => 'bg-yellow-100 text-yellow-800',
                                        'qualified' => 'bg-purple-100 text-purple-800',
                                        'proposal' => 'bg-indigo-100 text-indigo-800',
                                        'won' => 'bg-green-100 text-green-800',
                                        'lost' => 'bg-red-100 text-red-800',
                                    ];
                                    $statusLabels = [
                                        'new' => 'Baru',
                                        'contacted' => 'Dihubungi',
                                        'qualified' => 'Qualified',
                                        'proposal' => 'Proposal',
                                        'won' => 'Won',
                                        'lost' => 'Lost',
                                    ];
                                @endphp
                                <select wire:change="updateStatus({{ $lead->id }}, $event.target.value)"
                                    class="rounded-full text-xs font-medium px-2.5 py-0.5 border-0 {{ $statusColors[$lead->status] ?? 'bg-gray-100 text-gray-800' }}">
                                    @foreach($statusLabels as $val => $lbl)
                                        <option value="{{ $val }}" {{ $lead->status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $lead->assignedUser?->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $lead->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                @if($showTrashed)
                                    <button wire:click="restore({{ $lead->id }})" wire:confirm="Pulihkan lead ini?" class="text-blue-600 hover:text-blue-800 font-medium mr-3">Pulihkan</button>
                                    <button wire:click="forceDelete({{ $lead->id }})" wire:confirm="Hapus permanen?" class="text-red-600 hover:text-red-800 font-medium">Hapus Permanen</button>
                                @else
                                    <a href="{{ route('admin.leads.edit', $lead->id) }}" class="text-blue-600 hover:text-blue-800 font-medium mr-3">Edit</a>
                                    <button wire:click="delete({{ $lead->id }})" wire:confirm="Hapus lead ini?" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <svg class="mx-auto w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <p class="mt-3 text-sm text-gray-500">Belum ada leads.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($leads->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">{{ $leads->links() }}</div>
        @endif
    </div>
</div>
