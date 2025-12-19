  <div class="bg-white dark:bg-default-50 rounded-xl shadow-lg border border-default-200 overflow-hidden">
      <div class="px-6 py-4 bg-gradient-to-r from-indigo-50 to-purple-50 border-b border-default-200 dark:from-indigo-900/10 dark:to-purple-900/10">
          <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                  <h3 class="text-lg font-semibold text-default-900 flex items-center gap-2">
                      <i class="ti ti-package text-indigo-600"></i>
                      Varian Produk
                  </h3>
                  <span class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm font-medium">
                      {{ $product->productVariants->count() }} Varian
                  </span>
              </div>
              <a href="{{ route('produk.variants.create', $product->id) }}"
                  class="inline-flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors shadow-lg shadow-primary/30">
                  <i class="ti ti-plus text-lg"></i>
                  <span class="font-medium">Tambah Varian</span>
              </a>
          </div>
      </div>
      <div class="p-6">
          @if ($product->productVariants->isNotEmpty())
              <div class="overflow-x-auto">
                  <table class="w-full">
                      <thead>
                          <tr class="border-b border-default-200">
                              <th class="text-left py-3 px-4 text-sm font-semibold text-default-700">Foto</th>
                              <th class="text-left py-3 px-4 text-sm font-semibold text-default-700">SKU</th>
                              <th class="text-left py-3 px-4 text-sm font-semibold text-default-700">Warna</th>
                              <th class="text-center py-3 px-4 text-sm font-semibold text-default-700">Ukuran</th>
                              <th class="text-right py-3 px-4 text-sm font-semibold text-default-700">Harga Modal</th>
                              <th class="text-right py-3 px-4 text-sm font-semibold text-default-700">Harga Jual</th>
                              <th class="text-center py-3 px-4 text-sm font-semibold text-default-700">Stok</th>
                              <th class="text-center py-3 px-4 text-sm font-semibold text-default-700">Aksi</th>
                          </tr>
                      </thead>
                      <tbody>
                          @foreach ($product->productVariants as $variant)
                              <tr class="border-b border-default-100 hover:bg-default-50 transition-colors">
                                  <td class="py-3 px-4">
                                      {{-- @php
                                          $primaryPhoto = $variant->fotoProduk->where('is_primary', true)->first()
                                                       ?? $variant->fotoProduk->first();
                                      @endphp
                                      @if($primaryPhoto) --}}
                                          <img src="{{ $variant->variantImage->first() ? asset('storage/' . $variant->variantImage->first()->image_path) : asset('images/no-image.png') }}"
                                               alt="{{ $variant->color_name }}"
                                               class="w-12 h-12 object-cover rounded-lg border border-default-200">
                                      {{-- @else --}}
                                          {{-- <div class="w-12 h-12 bg-default-100 rounded-lg flex items-center justify-center">
                                              <i class="ti ti-photo-off text-default-400"></i>
                                          </div> --}}
                                      {{-- @endif --}}
                                  </td>
                                  <td class="py-3 px-4">
                                      <code
                                          class="px-2 py-1 bg-default-100 rounded text-xs font-mono">{{ $variant->sku }}</code>
                                  </td>
                                  <td class="py-3 px-4">
                                      <span class="inline-flex items-center gap-2">
                                          <span class="w-4 h-4 rounded-full border border-default-300"
                                              style="background-color: {{ $variant->color_name }}"></span>
                                          <span class="text-sm">{{ $variant->color_name }}</span>
                                      </span>
                                  </td>
                                  <td class="py-3 px-4 text-center">
                                      <span
                                          class="px-2 py-1 bg-primary/10 text-primary rounded font-semibold text-sm">{{ $variant->size_number }}</span>
                                  </td>
                                  <td class="py-3 px-4 text-right text-sm text-default-700">
                                      Rp {{ number_format($variant->cost_price, 0, ',', '.') }}
                                  </td>
                                  <td class="py-3 px-4 text-right text-sm font-semibold text-default-900">
                                      Rp {{ number_format($variant->selling_price, 0, ',', '.') }}
                                  </td>
                                  <td class="py-3 px-4 text-center">
                                      @if ($variant->quantity > 10)
                                          <span
                                              class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">{{ $variant->quantity }}</span>
                                      @elseif($variant->quantity > 0)
                                          <span
                                              class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">{{ $variant->quantity }}</span>
                                      @else
                                          <span
                                              class="px-2 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">{{ $variant->quantity }}</span>
                                      @endif
                                  </td>
                                  <td class="py-3 px-4">
                                      <div class="flex items-center justify-center gap-2">
                                          <a href="{{ route('produk.variants.create', ['product' => $product->id, 'source_variant_id' => $variant->id]) }}"
                                              class="inline-flex items-center justify-center h-9 w-9 rounded-full bg-default-100 border border-default-200 text-default-900 transition-all duration-200 hover:border-primary hover:bg-primary hover:text-white"
                                              title="Tambah Ukuran (Copy Varian)">
                                              <i class="ti ti-copy text-lg"></i>
                                          </a>
                                          <a href="{{ route('variants.edit', $variant->id) }}"
                                              class="inline-flex items-center justify-center h-9 w-9 rounded-full bg-default-100 border border-default-200 text-default-900 transition-all duration-200 hover:border-primary hover:bg-primary hover:text-white"
                                              title="Edit">
                                              <i class="ti ti-edit text-lg"></i>
                                          </a>
                                          <form id="delete-variant-{{ $variant->id }}" action="{{ route('variants.destroy', $variant->id) }}" method="POST" class="inline">
                                              @csrf
                                              @method('DELETE')
                                              <button type="button" onclick="confirmDelete('delete-variant-{{ $variant->id }}')"
                                                  class="inline-flex items-center justify-center h-9 w-9 rounded-full bg-default-100 border border-default-200 text-default-900 transition-all duration-200 hover:border-primary hover:bg-primary hover:text-white"
                                                  title="Hapus">
                                                  <i class="ti ti-trash text-lg"></i>
                                              </button>
                                          </form>
                                      </div>
                                  </td>
                              </tr>
                          @endforeach
                      </tbody>
                  </table>
              </div>

              <!-- Variant Summary -->
              <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div class="p-4 bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg dark:from-blue-900/10 dark:to-blue-900/10">
                      <div class="flex items-center gap-3">
                          <div class="w-12 h-12 rounded-lg bg-blue-500 flex items-center justify-center">
                              <i class="ti ti-palette text-white text-xl"></i>
                          </div>
                          <div>
                              <p class="text-sm text-blue-700">Total Warna</p>
                              <p class="text-2xl font-bold text-blue-900">
                                  {{ $product->productVariants->unique('color_name')->count() }}</p>
                          </div>
                      </div>
                  </div>
                  <div class="p-4 bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg dark:from-purple-900/10 dark:to-purple-900/10">
                      <div class="flex items-center gap-3">
                          <div class="w-12 h-12 rounded-lg bg-purple-500 flex items-center justify-center">
                              <i class="ti ti-ruler-2 text-white text-xl"></i>
                          </div>
                          <div>
                              <p class="text-sm text-purple-700">Total Ukuran</p>
                              <p class="text-2xl font-bold text-purple-900">
                                  {{ $product->productVariants->unique('size_number')->count() }}</p>
                          </div>
                      </div>
                  </div>
                  <div class="p-4 bg-gradient-to-br from-green-50 to-green-100 rounded-lg dark:from-green-900/10 dark:to-green-900/10">
                      <div class="flex items-center gap-3">
                          <div class="w-12 h-12 rounded-lg bg-green-500 flex items-center justify-center">
                              <i class="ti ti-packages text-white text-xl"></i>
                          </div>
                          <div>
                              <p class="text-sm text-green-700">Total Stok</p>
                              <p class="text-2xl font-bold text-green-900">{{ $product->productVariants->sum('quantity') }}
                              </p>
                          </div>
                      </div>
                  </div>
              </div>
          @else
              <div class="text-center py-12">
                  <i class="ti ti-package-off text-6xl text-default-300 mb-3"></i>
                  <p class="text-default-500">Belum ada varian untuk produk ini</p>
                  <a href="{{ route('produk.variants.create', $product->id) }}"
                      class="mt-4 inline-flex items-center gap-2 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors shadow-lg shadow-primary/30">
                      <i class="ti ti-plus"></i> Tambah Varian
                  </a>
              </div>
          @endif
      </div>
  </div>
