<div>
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Robots.txt</h2>
        <p class="mt-1 text-sm text-gray-500">Kelola isi file robots.txt untuk mengatur akses mesin pencari.</p>
    </div>

    @include('core::components.flash-messages')

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <form wire:submit="save" class="p-6 space-y-6">
            <div>
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Konten Robots.txt</label>
                <textarea id="content" wire:model="content" rows="15"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm font-mono"
                    placeholder="User-agent: *&#10;Allow: /"></textarea>
            </div>

            <div class="bg-blue-50 rounded-lg p-4">
                <h4 class="text-sm font-medium text-blue-800 mb-2">Panduan Robots.txt</h4>
                <ul class="text-sm text-blue-700 space-y-1">
                    <li><code class="bg-blue-100 px-1 rounded">User-agent: *</code> — Berlaku untuk semua crawler</li>
                    <li><code class="bg-blue-100 px-1 rounded">Allow: /</code> — Izinkan akses ke semua halaman</li>
                    <li><code class="bg-blue-100 px-1 rounded">Disallow: /admin</code> — Blokir akses ke halaman admin</li>
                    <li><code class="bg-blue-100 px-1 rounded">Sitemap: {{ url('sitemap.xml') }}</code> — Lokasi sitemap</li>
                </ul>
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
