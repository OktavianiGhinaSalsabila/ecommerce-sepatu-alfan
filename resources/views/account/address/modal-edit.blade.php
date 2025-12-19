<!-- Edit Modal -->
<div id="hs-edit-address-modal-{{ $address->id }}" class="hs-overlay hidden w-full h-full fixed top-0 left-0 z-[60] overflow-x-hidden overflow-y-auto">
    <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto">
        <div class="flex flex-col bg-white border shadow-sm rounded-xl dark:bg-gray-800 dark:border-gray-700 dark:shadow-slate-700/[.7]">
            <div class="flex justify-between items-center py-3 px-4 border-b dark:border-gray-700">
                <h3 class="font-bold text-gray-800 dark:text-white">
                    Edit Address
                </h3>
                <button type="button" class="hs-dropdown-toggle inline-flex flex-shrink-0 justify-center items-center h-8 w-8 rounded-md text-gray-500 hover:text-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 focus:ring-offset-white transition-all text-sm dark:focus:ring-gray-700 dark:focus:ring-offset-gray-800" data-hs-overlay="#hs-edit-address-modal-{{ $address->id }}">
                    <span class="sr-only">Close</span>
                    <i class="ti ti-x text-lg"></i>
                </button>
            </div>
            <div class="p-4 overflow-y-auto">
                <form action="{{ route('alamat.update', $address->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-2 dark:text-white">Label (e.g., Home, Office)</label>
                            <input type="text" name="label" value="{{ $address->label }}" class="py-3 px-4 block w-full border-gray-200 rounded-md text-sm focus:border-primary focus:ring-primary dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2 dark:text-white">Recipient Name</label>
                            <input type="text" name="recipient_name" value="{{ $address->recipient_name }}" class="py-3 px-4 block w-full border-gray-200 rounded-md text-sm focus:border-primary focus:ring-primary dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2 dark:text-white">Phone Number</label>
                            <input type="text" name="recipient_phone" value="{{ $address->recipient_phone }}" class="py-3 px-4 block w-full border-gray-200 rounded-md text-sm focus:border-primary focus:ring-primary dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2 dark:text-white">Address Line</label>
                            <textarea name="address_line" class="py-3 px-4 block w-full border-gray-200 rounded-md text-sm focus:border-primary focus:ring-primary dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400" rows="3" required>{{ $address->address_line }}</textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-2 dark:text-white">City</label>
                                <input type="text" name="city" value="{{ $address->city }}" class="py-3 px-4 block w-full border-gray-200 rounded-md text-sm focus:border-primary focus:ring-primary dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2 dark:text-white">Province</label>
                                <input type="text" name="province" value="{{ $address->province }}" class="py-3 px-4 block w-full border-gray-200 rounded-md text-sm focus:border-primary focus:ring-primary dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400" required>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2 dark:text-white">Postal Code</label>
                            <input type="text" name="postal_code" value="{{ $address->postal_code }}" class="py-3 px-4 block w-full border-gray-200 rounded-md text-sm focus:border-primary focus:ring-primary dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400" required>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-end gap-x-2">
                        <button type="button" class="hs-dropdown-toggle py-3 px-4 inline-flex justify-center items-center gap-2 rounded-md border border-transparent font-semibold bg-gray-100 text-gray-800 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all text-sm dark:bg-gray-700 dark:hover:bg-gray-600 dark:focus:ring-offset-gray-800 dark:text-white" data-hs-overlay="#hs-edit-address-modal-{{ $address->id }}">
                            Cancel
                        </button>
                        <button type="submit" class="py-3 px-4 inline-flex justify-center items-center gap-2 rounded-md border border-transparent font-semibold bg-primary text-white hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-all text-sm dark:focus:ring-offset-gray-800">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
