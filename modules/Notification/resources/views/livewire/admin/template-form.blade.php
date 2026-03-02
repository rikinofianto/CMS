<div>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">{{ $templateId ? 'Edit Template' : 'Tambah Template' }}</h2>
        <p class="mt-1 text-sm text-gray-500">{{ $templateId ? 'Perbarui template notifikasi.' : 'Buat template notifikasi baru.' }}</p>
    </div>

    @include('core::components.flash-messages')

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <form wire:submit="save" class="p-6 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Template</label>
                    <input type="text" id="name" wire:model="name"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="Nama template">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug</label>
                    <input type="text" id="slug" wire:model="slug"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm font-mono"
                        placeholder="nama-template">
                    @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                    <select id="type" wire:model="type"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <option value="email">Email</option>
                        <option value="database">Database</option>
                    </select>
                    @error('type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="event" class="block text-sm font-medium text-gray-700 mb-1">Event</label>
                    <select id="event" wire:model="event"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <option value="new_submission">Form Submission Baru</option>
                        <option value="new_user">Pengguna Baru</option>
                        <option value="backup_complete">Backup Selesai</option>
                    </select>
                    @error('event') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center pt-6">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="is_active" class="sr-only peer">
                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        <span class="ml-3 text-sm font-medium text-gray-700">Aktif</span>
                    </label>
                </div>
            </div>

            {{-- Subject (multi-language) --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="subject_id" class="block text-xs text-gray-500 mb-1">Bahasa Indonesia</label>
                        <input type="text" id="subject_id" wire:model="subject.id"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                            placeholder="Subject dalam Bahasa Indonesia">
                        @error('subject.id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="subject_en" class="block text-xs text-gray-500 mb-1">English</label>
                        <input type="text" id="subject_en" wire:model="subject.en"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                            placeholder="Subject in English">
                    </div>
                </div>
            </div>

            {{-- Body (multi-language) --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Body</label>
                <div class="space-y-4">
                    <div>
                        <label for="body_id" class="block text-xs text-gray-500 mb-1">Bahasa Indonesia</label>
                        <textarea id="body_id" wire:model="body.id" rows="5"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                            placeholder="Isi template dalam Bahasa Indonesia"></textarea>
                        @error('body.id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="body_en" class="block text-xs text-gray-500 mb-1">English</label>
                        <textarea id="body_en" wire:model="body.en" rows="5"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                            placeholder="Template body in English"></textarea>
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 rounded-lg p-4">
                <h4 class="text-sm font-medium text-blue-800 mb-2">Variabel yang tersedia</h4>
                <div class="flex flex-wrap gap-2">
                    <code class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">@{{ name }}</code>
                    <code class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">@{{ email }}</code>
                    <code class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">@{{ site_name }}</code>
                    <code class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">@{{ date }}</code>
                    <code class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">@{{ url }}</code>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
                <button type="submit"
                    class="inline-flex items-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ $templateId ? 'Perbarui' : 'Simpan' }}
                </button>
                <a href="{{ route('admin.notification-templates.index') }}"
                    class="inline-flex items-center px-4 py-2.5 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
