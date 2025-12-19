<div
    class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/10 dark:to-emerald-900/10 rounded-xl shadow-lg border border-default-200 overflow-hidden">
    <div class="px-6 py-4 bg-gradient-to-r from-green-500/10 to-emerald-500/10 border-b border-green-200">
        <h3 class="text-lg font-semibold text-default-900 flex items-center gap-2">
            <i class="ti ti-currency-dollar text-green-600"></i>
            Range Harga
        </h3>
    </div>
    <div class="p-6 space-y-4">
        @if ($product->variants->isNotEmpty())
            @php
                $minPrice = $product->variants->min('selling_price');
                $maxPrice = $product->variants->max('selling_price');
                $avgPrice = $product->variants->avg('selling_price');
            @endphp
            <div>
                <p class="text-sm text-default-600 mb-1">Harga Terendah</p>
                <p class="text-2xl font-bold text-green-600">
                    Rp {{ number_format($minPrice, 0, ',', '.') }}
                </p>
            </div>
            <div class="pt-4 border-t border-green-200">
                <p class="text-sm text-default-600 mb-1">Harga Tertinggi</p>
                <p class="text-xl font-semibold text-default-900">
                    Rp {{ number_format($maxPrice, 0, ',', '.') }}
                </p>
            </div>
            <div class="pt-4 border-t border-green-200">
                <p class="text-sm text-default-600 mb-1">Rata-rata Harga</p>
                <p class="text-lg font-medium text-default-700">
                    Rp {{ number_format($avgPrice, 0, ',', '.') }}
                </p>
            </div>
            <div class="pt-4 border-t border-green-200">
                @php
                    $totalCost = $product->variants->sum('cost_price');
                    $totalSelling = $product->variants->sum('selling_price');
                    $totalMargin = $totalSelling - $totalCost;
                    $avgMarginPercentage = $totalCost > 0 ? ($totalMargin / $totalCost) * 100 : 0;
                @endphp
                <div class="flex justify-between items-center">
                    <span class="text-sm text-default-600">Avg Margin</span>
                    <span class="text-lg font-bold text-green-600">
                        {{ number_format($avgMarginPercentage, 1) }}%
                    </span>
                </div>
            </div>
        @else
            <div class="text-center py-8">
                <i class="ti ti-currency-off text-4xl text-default-300 mb-2"></i>
                <p class="text-sm text-default-500">Belum ada data harga</p>
            </div>
        @endif
    </div>
</div>
