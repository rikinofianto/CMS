<div class="max-w-3xl mx-auto space-y-6">
    {{-- Profile Information Card --}}
    <div class="card">
        <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Informasi Profil</h3>
            <p class="mt-1 text-sm text-gray-500">Perbarui nama dan alamat email akun Anda.</p>
        </div>

        <form wire:submit="updateProfile" class="px-6 py-5 space-y-5">
            {{-- Success Message --}}
            @if (session('profile_success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition
                    class="rounded-lg bg-green-50 p-4 border border-green-200">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-green-400 mr-3 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-sm font-medium text-green-800">{{ session('profile_success') }}</p>
                    </div>
                </div>
            @endif

            {{-- Name --}}
            <div>
                <label for="name" class="form-label">Nama</label>
                <input
                    wire:model="name"
                    id="name"
                    value="{{ old('name', $name) }}"
                    type="text"
                    autocomplete="name"
                    required
                    class="form-input mt-1 block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                >
                @error('name')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="form-label">Email</label>
                <input
                    wire:model="email"
                    id="email"
                    type="email"
                    autocomplete="email"
                    required
                    class="form-input mt-1 block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                >
                @error('email')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="flex justify-end pt-2">
                <button
                    type="submit"
                    class="btn-primary"
                    wire:loading.attr="disabled"
                >
                    <svg wire:loading wire:target="updateProfile" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Simpan Profil
                </button>
            </div>
        </form>
    </div>

    {{-- Change Password Card --}}
    <div class="card">
        <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Ubah Password</h3>
            <p class="mt-1 text-sm text-gray-500">Pastikan akun Anda menggunakan password yang kuat dan unik.</p>
        </div>

        <form wire:submit="updatePassword" class="px-6 py-5 space-y-5">
            {{-- Success Message --}}
            @if (session('password_success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition
                    class="rounded-lg bg-green-50 p-4 border border-green-200">
                    <div class="flex items-center">
                        <svg class="h-5 w-5 text-green-400 mr-3 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-sm font-medium text-green-800">{{ session('password_success') }}</p>
                    </div>
                </div>
            @endif

            {{-- Current Password --}}
            <div>
                <label for="current_password" class="form-label">Password Saat Ini</label>
                <input
                    wire:model="current_password"
                    id="current_password"
                    type="password"
                    autocomplete="current-password"
                    required
                    placeholder="Masukkan password saat ini"
                    class="form-input mt-1 block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                >
                @error('current_password')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- New Password --}}
            <div>
                <label for="new_password" class="form-label">Password Baru</label>
                <input
                    wire:model="new_password"
                    id="new_password"
                    type="password"
                    autocomplete="new-password"
                    required
                    placeholder="Minimal 8 karakter"
                    class="form-input mt-1 block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                >
                @error('new_password')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirm New Password --}}
            <div>
                <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                <input
                    wire:model="new_password_confirmation"
                    id="new_password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    required
                    placeholder="Ulangi password baru"
                    class="form-input mt-1 block w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                >
                @error('new_password_confirmation')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="flex justify-end pt-2">
                <button
                    type="submit"
                    class="btn-primary"
                    wire:loading.attr="disabled"
                >
                    <svg wire:loading wire:target="updatePassword" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Ubah Password
                </button>
            </div>
        </form>
    </div>
</div>
