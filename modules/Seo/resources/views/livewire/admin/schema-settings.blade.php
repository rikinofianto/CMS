<div>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Schema Markup</h2>
        <p class="mt-1 text-sm text-gray-500">Konfigurasi Schema.org Organization markup untuk SEO.</p>
    </div>

    @include('core::components.flash-messages')

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <form wire:submit="save" class="p-6 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="org_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Organisasi</label>
                    <input type="text" id="org_name" wire:model="org_name"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="Nama perusahaan">
                </div>
                <div>
                    <label for="org_url" class="block text-sm font-medium text-gray-700 mb-1">URL Website</label>
                    <input type="url" id="org_url" wire:model="org_url"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="https://example.com">
                </div>
            </div>

            <div>
                <label for="org_logo" class="block text-sm font-medium text-gray-700 mb-1">URL Logo</label>
                <input type="text" id="org_logo" wire:model="org_logo"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                    placeholder="https://example.com/logo.png">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="org_phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                    <input type="text" id="org_phone" wire:model="org_phone"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="+62 xxx xxx xxxx">
                </div>
                <div>
                    <label for="org_email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="org_email" wire:model="org_email"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="info@example.com">
                </div>
            </div>

            <div>
                <label for="org_address" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea id="org_address" wire:model="org_address" rows="3"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                    placeholder="Jl. Contoh No. 123, Kota, Provinsi"></textarea>
            </div>

            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-sm font-medium text-gray-700 mb-2">Preview JSON-LD</h4>
                <pre class="text-xs text-gray-600 font-mono overflow-x-auto">@php
echo json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $org_name ?: '(Nama Organisasi)',
    'url' => $org_url ?: '(URL)',
    'logo' => $org_logo ?: '(URL Logo)',
    'telephone' => $org_phone ?: '(Telepon)',
    'email' => $org_email ?: '(Email)',
    'address' => $org_address ?: '(Alamat)',
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
@endphp</pre>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-200">
                <button type="submit"
                    class="inline-flex items-center px-4 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
