<div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
    <div class="px-6 py-4 bg-gradient-to-r from-orange-50 to-amber-50 border-b border-default-200 dark:from-orange-900/10 dark:to-amber-900/10">
        <h3 class="text-lg font-semibold text-default-900 flex items-center gap-2">
            <i class="ti ti-chart-bar text-orange-600"></i>
            Ringkasan Stok
        </h3>
    </div>
    <div class="p-6 space-y-4">
        @if ($product->productVariants->isNotEmpty())
            @php
                $totalStock = $product->productVariants->sum('quantity');
                $variantsInStock = $product->productVariants->where('quantity', '>', 0)->count();
                $variantsOutOfStock = $product->productVariants->where('quantity', '=', 0)->count();
                $lowStock = $product->productVariants
                    ->where('quantity', '>', 0)
                    ->where('quantity', '<=', 10)
                    ->count();
            @endphp

            <div
                class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg dark:from-blue-900/10 dark:to-blue-900/10 ">
                <div>
                    <p class="text-sm text-blue-700">Total Stok</p>
                    <p class="text-3xl font-bold text-blue-900">{{ $totalStock }}</p>
                </div>
                <div class="w-14 h-14 rounded-full bg-blue-500 flex items-center justify-center">
                    <i class="ti ti-package text-white text-2xl"></i>
                </div>
            </div>

            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg dark:bg-green-900/10">
                    <span class="text-sm text-green-700 dark:text-default flex items-center gap-2">
                        <i class="ti ti-circle-check"></i>
                        Varian Tersedia
                    </span>
                    <span class="font-bold text-green-900">{{ $variantsInStock }}</span>
                </div>

                @if ($lowStock > 0)
                    <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                        <span class="text-sm text-yellow-700 flex items-center gap-2">
                            <i class="ti ti-alert-triangle"></i>
                            Stok Menipis
                        </span>
                        <span class="font-bold text-yellow-900">{{ $lowStock }}</span>
                    </div>
                @endif

                @if ($variantsOutOfStock > 0)
                    <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                        <span class="text-sm text-red-700 flex items-center gap-2">
                            <i class="ti ti-circle-x"></i>
                            Stok Habis
                        </span>
                        <span class="font-bold text-red-900">{{ $variantsOutOfStock }}</span>
                    </div>
                @endif
            </div>
        @else
            <div class="text-center py-8">
                <i class="ti ti-package-off text-4xl text-default-300 mb-2"></i>
                <p class="text-sm text-default-500">Belum ada data stok</p>
            </div>
        @endif
    </div>
</div>
