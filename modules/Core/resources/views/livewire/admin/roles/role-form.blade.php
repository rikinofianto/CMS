<div>
    {{-- Page Header --}}
    <div class="mb-6">
        <div class="flex items-center space-x-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('admin.roles.index') }}" class="hover:text-blue-600 transition-colors">Role & Izin</a>
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="text-gray-900">{{ $roleId ? 'Edit Role' : 'Tambah Role' }}</span>
        </div>
        <h2 class="text-xl font-bold text-gray-900">{{ $roleId ? 'Edit Role' : 'Tambah Role Baru' }}</h2>
        <p class="mt-1 text-sm text-gray-500">{{ $roleId ? 'Perbarui role dan izin aksesnya.' : 'Buat role baru dan tentukan izin aksesnya.' }}</p>
    </div>

    <form wire:submit="save">
        {{-- Role Name --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Informasi Role</h3>
            </div>
            <div class="p-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Role</label>
                    <input type="text" id="name" wire:model="name"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                        placeholder="Contoh: Editor, Admin, dll">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Permissions --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Izin Akses</h3>
                    <span class="text-sm text-gray-500">{{ count($selectedPermissions) }} izin dipilih</span>
                </div>
            </div>
            <div class="p-6">
                @if($groupedPermissions->isEmpty())
                    <div class="text-center py-8">
                        <svg class="mx-auto w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <p class="mt-3 text-sm text-gray-500">Belum ada izin yang tersedia.</p>
                    </div>
                @else
                    <div class="space-y-6">
                        @foreach($groupedPermissions as $group => $permissions)
                            <div class="border border-gray-200 rounded-lg overflow-hidden">
                                {{-- Group Header --}}
                                <div class="bg-gray-50 px-4 py-3 flex items-center justify-between">
                                    <div class="flex items-center">
                                        <button type="button" wire:click="toggleGroup('{{ $group }}')"
                                            class="mr-3 flex items-center justify-center w-5 h-5 rounded border transition-colors
                                                @if(count(array_intersect($permissions->pluck('name')->toArray(), $selectedPermissions)) === $permissions->count())
                                                    bg-blue-600 border-blue-600
                                                @elseif(count(array_intersect($permissions->pluck('name')->toArray(), $selectedPermissions)) > 0)
                                                    bg-blue-600 border-blue-600
                                                @else
                                                    bg-white border-gray-300 hover:border-blue-400
                                                @endif
                                            ">
                                            @if(count(array_intersect($permissions->pluck('name')->toArray(), $selectedPermissions)) === $permissions->count())
                                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                            @elseif(count(array_intersect($permissions->pluck('name')->toArray(), $selectedPermissions)) > 0)
                                                <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                                </svg>
                                            @endif
                                        </button>
                                        <h4 class="text-sm font-semibold text-gray-900 capitalize">{{ $group }}</h4>
                                    </div>
                                    <span class="text-xs text-gray-500">
                                        {{ count(array_intersect($permissions->pluck('name')->toArray(), $selectedPermissions)) }}/{{ $permissions->count() }}
                                    </span>
                                </div>

                                {{-- Permissions Grid --}}
                                <div class="px-4 py-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                    @foreach($permissions as $permission)
                                        <label class="flex items-center space-x-3 cursor-pointer group">
                                            <input type="checkbox"
                                                wire:click="togglePermission('{{ $permission->name }}')"
                                                @checked(in_array($permission->name, $selectedPermissions))
                                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 focus:ring-offset-0">
                                            <span class="text-sm text-gray-700 group-hover:text-gray-900">
                                                {{ str_replace($group . '.', '', $permission->name) }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center justify-end space-x-3">
            <a href="{{ route('admin.roles.index') }}"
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
                <span wire:loading.remove wire:target="save">{{ $roleId ? 'Perbarui Role' : 'Simpan Role' }}</span>
                <span wire:loading wire:target="save">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>
