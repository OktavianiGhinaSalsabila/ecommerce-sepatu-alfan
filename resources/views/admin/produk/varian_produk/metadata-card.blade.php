<div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
    <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-default-200 dark:from-blue-900/10 dark:to-indigo-900/10">
        <h3 class="text-lg font-semibold text-default-900 flex items-center gap-2">
            <i class="ti ti-clock text-blue-600"></i>
            Informasi Sistem
        </h3>
    </div>
    <div class="p-6 space-y-3 text-sm">
        <div class="flex items-start gap-2">
            <i class="ti ti-calendar text-default-400 mt-0.5"></i>
            <div class="flex-1">
                <p class="text-default-500">Dibuat pada</p>
                <p class="font-medium text-default-900">{{ $product->created_at->format('d F Y, H:i') }}</p>
            </div>
        </div>
        <div class="flex items-start gap-2">
            <i class="ti ti-refresh text-default-400 mt-0.5"></i>
            <div class="flex-1">
                <p class="text-default-500">Terakhir diupdate</p>
                <p class="font-medium text-default-900">{{ $product->updated_at->format('d F Y, H:i') }}</p>
            </div>
        </div>
    </div>
</div>
