<div>
    {{-- Page Header --}}
    <div class="mb-6">
        <div class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('admin.services.index') }}" class="hover:text-blue-600 transition-colors">Layanan</a>
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="text-gray-900">{{ $serviceId ? 'Edit Layanan' : 'Tambah Layanan' }}</span>
        </div>
        <h2 class="text-xl font-bold text-gray-900">{{ $serviceId ? 'Edit Layanan' : 'Tambah Layanan Baru' }}</h2>
        <p class="mt-1 text-sm text-gray-500">{{ $serviceId ? 'Perbarui informasi layanan.' : 'Isi formulir untuk menambahkan layanan baru.' }}</p>
    </div>

    <form wire:submit="save">
        {{-- Basic Information --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Informasi Dasar</h3>
            </div>
            <div class="p-6 space-y-6">
                {{-- Category --}}
                <div>
                    <label for="service_category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select id="service_category_id" wire:model="service_category_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->getTranslation('name', 'id') }}</option>
                        @endforeach
                    </select>
                    @error('service_category_id')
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
                        placeholder="contoh-slug-layanan">
                    @error('slug')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Icon --}}
                <div>
                    <label for="icon" class="block text-sm font-medium text-gray-700 mb-1">Ikon</label>
                    <input type="text" id="icon" wire:model="icon"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="Nama ikon (misal: briefcase, code, chart-bar)">
                    @error('icon')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status & Sort Order --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select id="status" wire:model="status"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                            @foreach($statuses as $statusOption)
                                <option value="{{ $statusOption->value }}">{{ $statusOption->label() }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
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

                {{-- Featured Toggle --}}
                <div class="flex items-center justify-between">
                    <div>
                        <label for="is_featured" class="text-sm font-medium text-gray-700">Layanan Unggulan</label>
                        <p class="text-sm text-gray-500">Tandai sebagai layanan unggulan untuk ditampilkan di halaman utama.</p>
                    </div>
                    <button type="button" wire:click="$toggle('is_featured')"
                        class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 {{ $is_featured ? 'bg-blue-600' : 'bg-gray-200' }}"
                        role="switch" aria-checked="{{ $is_featured ? 'true' : 'false' }}">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $is_featured ? 'translate-x-5' : 'translate-x-0' }}"></span>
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
                            <label for="excerpt_id" class="block text-sm font-medium text-gray-700 mb-1">Ringkasan (ID)</label>
                            <textarea id="excerpt_id" wire:model="excerpt.id" rows="3"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Ringkasan singkat layanan"></textarea>
                        </div>
                        <div>
                            <label for="content_id" class="block text-sm font-medium text-gray-700 mb-1">Konten (ID)</label>
                            <textarea id="content_id" wire:model="content.id" rows="8"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Deskripsi lengkap layanan"></textarea>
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
                            <label for="excerpt_en" class="block text-sm font-medium text-gray-700 mb-1">Excerpt (EN)</label>
                            <textarea id="excerpt_en" wire:model="excerpt.en" rows="3"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Brief summary of the service"></textarea>
                        </div>
                        <div>
                            <label for="content_en" class="block text-sm font-medium text-gray-700 mb-1">Content (EN)</label>
                            <textarea id="content_en" wire:model="content.en" rows="8"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Full description of the service"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SEO --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6" x-data="{ activeSeoTab: 'id' }">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">SEO</h3>
                    <div class="flex space-x-1 bg-gray-100 rounded-lg p-1">
                        <button type="button" @click="activeSeoTab = 'id'"
                            :class="activeSeoTab === 'id' ? 'bg-white shadow-sm text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                            class="px-3 py-1.5 text-sm font-medium rounded-md transition-colors">
                            Indonesia
                        </button>
                        <button type="button" @click="activeSeoTab = 'en'"
                            :class="activeSeoTab === 'en' ? 'bg-white shadow-sm text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                            class="px-3 py-1.5 text-sm font-medium rounded-md transition-colors">
                            English
                        </button>
                    </div>
                </div>
            </div>
            <div class="p-6 space-y-6">
                {{-- Indonesian SEO --}}
                <div x-show="activeSeoTab === 'id'" x-transition>
                    <div class="space-y-6">
                        <div>
                            <label for="meta_title_id" class="block text-sm font-medium text-gray-700 mb-1">Meta Title (ID)</label>
                            <input type="text" id="meta_title_id" wire:model="meta_title.id"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Meta title untuk SEO">
                        </div>
                        <div>
                            <label for="meta_description_id" class="block text-sm font-medium text-gray-700 mb-1">Meta Description (ID)</label>
                            <textarea id="meta_description_id" wire:model="meta_description.id" rows="3"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Meta description untuk SEO"></textarea>
                        </div>
                    </div>
                </div>

                {{-- English SEO --}}
                <div x-show="activeSeoTab === 'en'" x-transition>
                    <div class="space-y-6">
                        <div>
                            <label for="meta_title_en" class="block text-sm font-medium text-gray-700 mb-1">Meta Title (EN)</label>
                            <input type="text" id="meta_title_en" wire:model="meta_title.en"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Meta title for SEO">
                        </div>
                        <div>
                            <label for="meta_description_en" class="block text-sm font-medium text-gray-700 mb-1">Meta Description (EN)</label>
                            <textarea id="meta_description_en" wire:model="meta_description.en" rows="3"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                placeholder="Meta description for SEO"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Benefits --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
            <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">Keuntungan / Benefit</h3>
                <button type="button" wire:click="addBenefit"
                    class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Benefit
                </button>
            </div>
            <div class="p-6">
                @if(count($benefits) === 0)
                    <p class="text-sm text-gray-500 text-center py-4">Belum ada benefit. Klik "Tambah Benefit" untuk menambahkan.</p>
                @else
                    <div class="space-y-6">
                        @foreach($benefits as $index => $benefit)
                            <div class="border border-gray-200 rounded-lg p-4" x-data="{ benefitTab: 'id' }">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-600 text-xs font-bold">{{ $index + 1 }}</span>
                                        <div class="flex space-x-1 bg-gray-100 rounded-lg p-1">
                                            <button type="button" @click="benefitTab = 'id'"
                                                :class="benefitTab === 'id' ? 'bg-white shadow-sm text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                                                class="px-2 py-1 text-xs font-medium rounded-md transition-colors">ID</button>
                                            <button type="button" @click="benefitTab = 'en'"
                                                :class="benefitTab === 'en' ? 'bg-white shadow-sm text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                                                class="px-2 py-1 text-xs font-medium rounded-md transition-colors">EN</button>
                                        </div>
                                    </div>
                                    <button type="button" wire:click="removeBenefit({{ $index }})"
                                        wire:confirm="Yakin ingin menghapus benefit ini?"
                                        class="text-red-500 hover:text-red-700 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>

                                {{-- Indonesian benefit --}}
                                <div x-show="benefitTab === 'id'" x-transition>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Benefit (ID) <span class="text-red-500">*</span></label>
                                            <input type="text" wire:model="benefits.{{ $index }}.title.id"
                                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                                placeholder="Judul benefit">
                                            @error("benefits.{$index}.title.id")
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Ikon</label>
                                            <input type="text" wire:model="benefits.{{ $index }}.icon"
                                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                                placeholder="Nama ikon">
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi (ID)</label>
                                        <textarea wire:model="benefits.{{ $index }}.description.id" rows="2"
                                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                            placeholder="Deskripsi benefit"></textarea>
                                    </div>
                                </div>

                                {{-- English benefit --}}
                                <div x-show="benefitTab === 'en'" x-transition>
                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Benefit Title (EN)</label>
                                            <input type="text" wire:model="benefits.{{ $index }}.title.en"
                                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                                placeholder="Benefit title">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">Description (EN)</label>
                                            <textarea wire:model="benefits.{{ $index }}.description.en" rows="2"
                                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                                placeholder="Benefit description"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center justify-end space-x-3">
            <a href="{{ route('admin.services.index') }}"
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
                <span wire:loading.remove wire:target="save">{{ $serviceId ? 'Perbarui Layanan' : 'Simpan Layanan' }}</span>
                <span wire:loading wire:target="save">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>
