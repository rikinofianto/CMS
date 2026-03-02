<div>
    {{-- Page Header --}}
    <div class="mb-6">
        <div class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('admin.case-studies.index') }}" class="hover:text-blue-600 transition-colors">Studi Kasus</a>
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="text-gray-900">{{ $caseStudyId ? 'Edit Studi Kasus' : 'Tambah Studi Kasus' }}</span>
        </div>
        <h2 class="text-xl font-bold text-gray-900">{{ $caseStudyId ? 'Edit Studi Kasus' : 'Tambah Studi Kasus Baru' }}</h2>
        <p class="mt-1 text-sm text-gray-500">{{ $caseStudyId ? 'Perbarui informasi studi kasus.' : 'Isi formulir untuk menambahkan studi kasus baru.' }}</p>
    </div>

    <form wire:submit="save">
        {{-- Basic Information --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Informasi Dasar</h3>
            </div>
            <div class="p-6 space-y-6">
                {{-- Service --}}
                <div>
                    <label for="service_id" class="block text-sm font-medium text-gray-700 mb-1">Layanan</label>
                    <select id="service_id" wire:model="service_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <option value="">Pilih Layanan</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->getTranslation('title', 'id') }}</option>
                        @endforeach
                    </select>
                    @error('service_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Client Name --}}
                <div>
                    <label for="client_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Klien</label>
                    <input type="text" id="client_name" wire:model="client_name"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="Masukkan nama klien">
                    @error('client_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Slug --}}
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">
                        Slug
                        <span class="text-gray-400 font-normal">(otomatis jika dikosongkan)</span>
                    </label>
                    <input type="text" id="slug" wire:model="slug"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="contoh-slug-studi-kasus">
                    @error('slug')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Sort Order & Published At --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                        <input type="number" id="sort_order" wire:model="sort_order"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                            min="0">
                        @error('sort_order')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="published_at" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Publikasi</label>
                        <input type="datetime-local" id="published_at" wire:model="published_at"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        @error('published_at')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Active Toggle --}}
                <div class="flex items-center justify-between">
                    <div>
                        <label for="is_active" class="text-sm font-medium text-gray-700">Status Aktif</label>
                        <p class="text-sm text-gray-500">Studi kasus yang tidak aktif tidak akan ditampilkan di situs.</p>
                    </div>
                    <button type="button" wire:click="$toggle('is_active')"
                        class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 {{ $is_active ? 'bg-blue-600' : 'bg-gray-200' }}"
                        role="switch" aria-checked="{{ $is_active ? 'true' : 'false' }}">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Translatable Content --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6" x-data="{ activeTab: 'id' }">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Konten</h3>
                    <div class="flex space-x-1 bg-gray-100 rounded-lg p-1">
                        <button type="button" @click="activeTab = 'id'"
                            :class="activeTab === 'id' ? 'bg-white shadow-sm text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                            class="px-3 py-1.5 text-sm font-medium rounded-md transition-colors">
                            Indonesia
                        </button>
                        <button type="button" @click="activeTab = 'en'"
                            :class="activeTab === 'en' ? 'bg-white shadow-sm text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                            class="px-3 py-1.5 text-sm font-medium rounded-md transition-colors">
                            English
                        </button>
                    </div>
                </div>
            </div>
            <div class="p-6 space-y-6">
                {{-- Indonesian --}}
                <div x-show="activeTab === 'id'" x-transition>
                    <div class="space-y-6">
                        <div>
                            <label for="title_id" class="block text-sm font-medium text-gray-700 mb-1">Judul (ID) <span class="text-red-500">*</span></label>
                            <input type="text" id="title_id" wire:model="title.id"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Masukkan judul dalam Bahasa Indonesia">
                            @error('title.id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="content_id" class="block text-sm font-medium text-gray-700 mb-1">Konten (ID)</label>
                            <textarea id="content_id" wire:model="content.id" rows="8"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Deskripsi lengkap studi kasus"></textarea>
                        </div>
                        <div>
                            <label for="result_id" class="block text-sm font-medium text-gray-700 mb-1">Hasil (ID)</label>
                            <textarea id="result_id" wire:model="result.id" rows="4"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Hasil yang dicapai dari studi kasus"></textarea>
                        </div>
                    </div>
                </div>

                {{-- English --}}
                <div x-show="activeTab === 'en'" x-transition>
                    <div class="space-y-6">
                        <div>
                            <label for="title_en" class="block text-sm font-medium text-gray-700 mb-1">Title (EN)</label>
                            <input type="text" id="title_en" wire:model="title.en"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Enter title in English">
                        </div>
                        <div>
                            <label for="content_en" class="block text-sm font-medium text-gray-700 mb-1">Content (EN)</label>
                            <textarea id="content_en" wire:model="content.en" rows="8"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Full description of the case study"></textarea>
                        </div>
                        <div>
                            <label for="result_en" class="block text-sm font-medium text-gray-700 mb-1">Result (EN)</label>
                            <textarea id="result_en" wire:model="result.en" rows="4"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Results achieved from the case study"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center justify-end space-x-3">
            <a href="{{ route('admin.case-studies.index') }}"
                class="inline-flex items-center px-4 py-2.5 bg-white text-gray-700 text-sm font-medium rounded-lg border border-gray-300 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                Batal
            </a>
            <button type="submit"
                class="inline-flex items-center px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                wire:loading.attr="disabled">
                <svg wire:loading wire:target="save" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span wire:loading.remove wire:target="save">{{ $caseStudyId ? 'Perbarui Studi Kasus' : 'Simpan Studi Kasus' }}</span>
                <span wire:loading wire:target="save">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>
