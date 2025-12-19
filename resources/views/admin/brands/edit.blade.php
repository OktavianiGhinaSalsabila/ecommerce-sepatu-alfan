<div id="modal-edit-{{ $item->id }}"
        class="hs-overlay w-full h-full fixed top-0 left-0 z-[80] transition-all duration-500 overflow-x-hidden overflow-y-auto hidden pointer-events-none">
        <div
            class="-translate-y-5 hs-overlay-open:translate-y-0 hs-overlay-open:opacity-100 opacity-0 ease-in-out transition-all duration-500 sm:max-w-lg sm:w-full my-8 sm:mx-auto flex flex-col bg-white shadow-sm rounded dark:bg-default-50">
            <div class="flex flex-col border border-default-200 shadow-sm rounded-lg  pointer-events-auto">
                <div class="flex justify-between items-center py-3 px-4 border-b border-default-200">
                    <h3 class="text-lg font-medium text-default-900">
                        Edit Brand
                    </h3>
                    <button type="button" class="text-default-600 cursor-pointer"
                        data-hs-overlay="#modal-edit-{{ $item->id }}">
                        <i class="ti ti-x text-lg"></i>
                    </button>
                </div>
                <form action="{{ route('brands.update', $item->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="p-4 overflow-y-auto">
                        <div class="mb-4">
                            <label for="nama_brand_{{ $item->id }}"
                                class="block text-sm font-medium text-default-700 mb-2">Nama Brand</label>
                            <input type="text" name="nama_brand" id="nama_brand_{{ $item->id }}"
                                class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                placeholder="Masukkan nama brand" value="{{ $item->nama_brand }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="logo_{{ $item->id }}"
                                class="block text-sm font-medium text-default-700 mb-2">Logo Brand</label>

                            @if(!empty($item->logo_brand))
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $item->logo_brand) }}" alt="Logo {{ $item->nama_brand }}"
                                        class="w-24 h-24 object-contain rounded border border-default-200 bg-white p-2">
                                </div>
                            @endif

                            <input type="file" name="logo_brand" id="logo_{{ $item->id }}" accept="image/*"
                                class="block w-full px-3 py-2 border border-default-300 rounded-md shadow-sm placeholder-default-400 focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary sm:text-sm">
                        </div>
                    <div class="flex justify-end items-center gap-x-2 py-3 px-4 border-t border-default-200">
                        <button type="button"
                            class="py-2 px-5 inline-flex items-center justify-center font-medium tracking-wide border align-middle duration-500 text-sm text-center bg-primary/5 hover:bg-primary border-primary/10 hover:border-primary text-primary hover:text-white rounded-md"
                            data-hs-overlay="#modal-edit-{{ $item->id }}">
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
