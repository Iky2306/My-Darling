<div x-show="showEditModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;"
    x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

    <div class="fixed inset-0 bg-gray-900 dark:bg-gray-800 opacity-70 dark:bg-opacity-80 transition-opacity z-40"></div>

    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0 relative z-50">
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full"
            @click.away="showEditModal = false" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

            {{-- ✅ ROUTE DIGANTI UNTUK KASIR --}}
            <form x-bind:action="'{{ route('admin.kasir.update', '') }}/' + selectedUser.id" method="POST">
                @csrf
                @method('PUT')

                <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="w-full">

                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100">
                                    Edit Kasir
                                </h3>

                                <button type="button" @click="showEditModal = false"
                                    class="text-gray-400 hover:text-gray-500 focus:outline-none">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Nama <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" required x-model="selectedUser.name"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600
                                    shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-500
                                    dark:bg-gray-700 dark:text-white">
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Username <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="username" required x-model="selectedUser.username"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600
                                    shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-500
                                    dark:bg-gray-700 dark:text-white">
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Nomor HP <span class="text-gray-400">(opsional)</span>
                                </label>
                                <input type="text" name="no_hp" x-model="selectedUser.no_hp"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600
                                    shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-500
                                    dark:bg-gray-700 dark:text-white"
                                    placeholder="Masukkan nomor HP">
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Alamat <span class="text-gray-400">(opsional)</span>
                                </label>
                                <textarea name="alamat" rows="3" x-model="selectedUser.alamat"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600
                                    shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-500
                                    dark:bg-gray-700 dark:text-white"
                                    placeholder="Masukkan alamat kasir"></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Password <span class="text-gray-400">(kosongkan jika tidak diubah)</span>
                                </label>
                                <input type="password" name="password"
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600
                                    shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-500
                                    dark:bg-gray-700 dark:text-white"
                                    placeholder="Masukkan password baru">
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Status
                                </label>

                                <div class="mt-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="status" value="active" x-model="selectedUser.status"
                                            class="focus:ring-orange-500 h-4 w-4 text-orange-600 border-gray-300">
                                        <span class="ml-3 text-sm text-gray-700 dark:text-gray-300">Aktif</span>
                                    </label>

                                    <label class="flex items-center mt-2">
                                        <input type="radio" name="status" value="inactive" x-model="selectedUser.status"
                                            class="focus:ring-orange-500 h-4 w-4 text-orange-600 border-gray-300">
                                        <span class="ml-3 text-sm text-gray-700 dark:text-gray-300">Tidak Aktif</span>
                                    </label>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-800 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit"
                        class="w-full inline-flex justify-center rounded-md shadow-sm px-4 py-2
                        bg-orange-500 text-white font-medium hover:bg-orange-600
                        focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500
                        dark:focus:ring-offset-gray-800 sm:ml-3 sm:w-auto sm:text-sm">
                        Simpan Perubahan
                    </button>

                    <button type="button" @click="showEditModal = false"
                        class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300
                        dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800
                        text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700
                        focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500
                        dark:focus:ring-offset-gray-800 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
