    <div id="modal-tambah"
        class="hs-overlay w-full h-full fixed top-0 left-0 z-[80] transition-all duration-500 overflow-x-hidden overflow-y-auto hidden pointer-events-none">
        <div
            class="-translate-y-5 hs-overlay-open:translate-y-0 hs-overlay-open:opacity-100 opacity-0 ease-in-out transition-all duration-500 sm:max-w-lg sm:w-full my-8 sm:mx-auto flex flex-col bg-white shadow-sm rounded dark:bg-default-50">
            <div class="flex flex-col border border-default-200 shadow-sm rounded-lg  pointer-events-auto">
                <div class="flex justify-between items-center py-3 px-4 border-b border-default-200">
                    <h3 class="text-lg font-medium text-default-900">
                        Tambah Supplier
                    </h3>
                    <button type="button" class="text-default-600 cursor-pointer" data-hs-overlay="#modal-tambah">
                        <i class="ti ti-x text-lg"></i>
                    </button>
                </div>
                <form action="{{ route('suppliers.store') }}" method="post">
                    @csrf
                    <div class="p-4 overflow-y-auto">
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-default-700 mb-2">Nama Supplier</label>
                            <input type="text" name="name" id="name" required
                                class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                placeholder="Masukkan nama supplier">
                        </div>

                        <div class="mb-4">
                            <label for="phone_number" class="block text-sm font-medium text-default-700 mb-2">No. Telepon</label>
                            <input type="text" name="phone_number" id="phone_number"
                                class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                placeholder="0812xxxxxx">
                        </div>

                        <div class="mb-4">
                            <label for="address" class="block text-sm font-medium text-default-700 mb-2">Alamat</label>
                            <textarea name="address" id="address" rows="3"
                                class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                placeholder="Masukkan alamat supplier"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-default-200">
                        <button type="button"
                            class="py-2 px-5 inline-flex items-center justify-center font-medium tracking-wide border align-middle duration-500 text-sm text-center bg-primary/5 hover:bg-primary border-primary/10 hover:border-primary text-primary hover:text-white rounded-md"
                            data-hs-overlay="#modal-tambah">
                            <i class="ti ti-x me-1"></i>
                            Close
                        </button>
                        <button class="py-2 px-5 inline-flex items-center justify-center font-medium tracking-wide border align-middle duration-500 text-sm text-center bg-primary hover:bg-primary-700 border-primary hover:border-primary-700 text-white rounded-md"
                            type="submit">
                            Save changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
