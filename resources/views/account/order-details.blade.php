@extends('layouts.base')

@section('content')

    @include('layouts.shared/navbar')

    @include('layouts.shared/mobile-nav')

    {{-- @include('layouts.shared/page-title' ,['subtitle' => 'Pages', 'title' => 'Order Detail']) --}}

    <section class="lg:py-12 pt-6 mt-20">
        <div class="container">
            <div class="grid lg:grid-cols-5 gap-6">
                @include('layouts.shared/account-menu')

                <div class="lg:col-span-4">
                    <div class="border border-default-200 rounded-lg p-6">
                        <div class="w-full">
                            <div class="pb-6 border-b border-default-200 mb-6">
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                    <div>
                                        <h3 class="text-xl font-semibold text-default-800">Order
                                            {{ $order->invoice_number }}</h3>
                                        <p class="text-sm text-default-500 mt-1">Placed on
                                            {{ $order->created_at->format('d M Y, H:i') }}</p>
                                    </div>
                                    <div class="flex gap-2">
                                        @php
                                            $statusClass = match ($order->status) {
                                                'pending' => 'bg-yellow-500/20 text-yellow-500',
                                                'processing' => 'bg-blue-500/20 text-blue-500',
                                                'shipped' => 'bg-indigo-500/20 text-indigo-500',
                                                'completed' => 'bg-green-500/20 text-green-500',
                                                'cancelled' => 'bg-red-500/20 text-red-500',
                                                default => 'bg-gray-500/20 text-gray-500',
                                            };
                                        @endphp
                                        <span
                                            class="inline-flex items-center gap-1 py-1.5 px-4 rounded-lg text-sm font-medium {{ $statusClass }}">
                                            {{ ucfirst($order->status) }}
                                        </span>

                                        @if($order->status == 'shipped')
                                            <form action="{{ route('orders.complete', $order->id) }}" method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin pesanan sudah diterima? Status akan diubah menjadi Selesai.');">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 py-1.5 px-4 rounded-lg text-sm font-medium bg-green-600 text-white hover:bg-green-700 transition-colors">
                                                    <i class="ti ti-check"></i> Pesanan Selesai
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>

                                @if($order->status == 'cancelled')
                                    <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg dark:bg-red-500/20">
                                        <h5 class="text-sm font-semibold text-red-800 mb-1">Alasan Pembatalan:</h5>
                                        <p class="text-sm text-red-700">{{ $order->alasan }}</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Order Progress -->
                            @if($order->status != 'cancelled')
                                <div class="relative mt-10 mb-12">
                                    <div class="md:flex hidden mx-20 -mb-6">
                                        <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden">
                                            @php
                                                $progress = match ($order->status) {
                                                    'pending' => '0%',
                                                    'processing' => '50%',
                                                    'shipped' => '75%',
                                                    'completed' => '100%',
                                                    default => '0%',
                                                };
                                            @endphp
                                            <div class="flex flex-col justify-center overflow-hidden bg-primary rounded-full transition-all duration-500"
                                                style="width: {{ $progress }}"></div>
                                        </div>
                                    </div>

                                    <div
                                        class="flex md:flex-row flex-col justify-between items-center gap-8 relative z-10 mx-10">
                                        <div class="flex flex-col justify-center items-center">
                                            <div
                                                class="{{ in_array($order->status, ['pending', 'processing', 'shipped', 'completed']) ? 'bg-primary text-white' : 'bg-default-100 text-default-400' }} rounded-full w-10 h-10 flex justify-center items-center transition-colors">
                                                <i class="ti ti-clipboard-list text-lg"></i>
                                            </div>
                                            <h4 class="text-sm text-default-800 mt-3 font-medium">Order Placed</h4>
                                        </div>

                                        <div class="flex flex-col justify-center items-center">
                                            <div
                                                class="{{ in_array($order->status, ['processing', 'shipped', 'completed']) ? 'bg-primary text-white' : 'bg-default-100 text-default-400' }} rounded-full w-10 h-10 flex justify-center items-center transition-colors">
                                                <i class="ti ti-credit-card text-lg"></i>
                                            </div>
                                            <h4 class="text-sm text-default-800 mt-3 font-medium">Payment</h4>
                                        </div>

                                        <div class="flex flex-col justify-center items-center">
                                            <div
                                                class="{{ in_array($order->status, ['processing', 'shipped', 'completed']) ? 'bg-primary text-white' : 'bg-default-100 text-default-400' }} rounded-full w-10 h-10 flex justify-center items-center transition-colors">
                                                <i class="ti ti-package text-lg"></i>
                                            </div>
                                            <h4 class="text-sm text-default-800 mt-3 font-medium">Processing</h4>
                                        </div>

                                        <div class="flex flex-col justify-center items-center">
                                            <div
                                                class="{{ in_array($order->status, ['shipped', 'completed']) ? 'bg-primary text-white' : 'bg-default-100 text-default-400' }} rounded-full w-10 h-10 flex justify-center items-center transition-colors">
                                                <i class="ti ti-truck text-lg"></i>
                                            </div>
                                            <h4 class="text-sm text-default-800 mt-3 font-medium">On the way</h4>
                                        </div>

                                        <div class="flex flex-col justify-center items-center">
                                            <div
                                                class="{{ in_array($order->status, ['completed']) ? 'bg-primary text-white' : 'bg-default-100 text-default-400' }} rounded-full w-10 h-10 flex justify-center items-center transition-colors">
                                                <i class="ti ti-check text-lg"></i>
                                            </div>
                                            <h4 class="text-sm text-default-800 mt-3 font-medium">Delivered</h4>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="grid grid-cols-1 mt-5">
                                <div class="overflow-hidden border border-default-200 rounded-md">
                                    <div class="relative overflow-x-auto">
                                        <table class="min-w-full">
                                            <thead class="bg-default-100 border-b border-dashed border-default-200">
                                                <tr>
                                                    <th scope="col"
                                                        class="px-6 py-3 text-start text-sm font-semibold text-default-800 uppercase w-[100px]">
                                                        Product</th>
                                                    <th scope="col" class="px-6 py-3 text-start sr-only min-w-[12rem]">
                                                        Product</th>
                                                    <th scope="col"
                                                        class="px-6 py-3 text-start text-sm font-semibold text-default-800 uppercase">
                                                        Price</th>
                                                    <th scope="col"
                                                        class="px-6 py-3 text-start text-sm font-semibold text-default-800 uppercase min-w-[10rem]">
                                                        Quantity</th>
                                                    <th scope="col"
                                                        class="px-6 py-3 text-start text-sm font-semibold text-default-800 uppercase w-[15rem]">
                                                        Subtotal</th>
                                                </tr><!--  end tr -->
                                            </thead>
                                            <tbody class="divide-y divide-dashed divide-default-200">
                                                @foreach($order->details as $detail)
                                                    <tr>
                                                        <td
                                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-default-800">
                                                            <img src="{{ $detail->productVariant->variantImage->first() ? asset('storage/' . $detail->productVariant->variantImage->first()->image_path) : asset('images/no-image.png') }}"
                                                                class="h-16 w-16 object-cover rounded">
                                                        </td>
                                                        <td
                                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-default-800">
                                                            <p class="text-base text-default-800">
                                                                {{ $detail->productVariant->product->name }}</p>
                                                            <p class="text-xs text-default-500">
                                                                {{ $detail->productVariant->color_name }} - Size
                                                                {{ $detail->productVariant->size_number }}</p>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-default-800">Rp
                                                            {{ number_format($detail->price, 0, ',', '.') }}</td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-default-800">
                                                            x{{ $detail->quantity }}</td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-default-800">Rp
                                                            {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-10">
                                <div class="grid lg:grid-cols-12 grid-cols-1 gap-4">
                                    <div class="lg:col-span-8 col-span-1">
                                        <div
                                            class="flex flex-wrap border border-default-200 rounded-lg divide-y md:divide-y-0 md:divide-x divide-default-200">
                                            <div class="md:w-1/2 w-auto grow">
                                                <div class="px-4 py-3 border-b border-default-200">
                                                    <h1 class="text-lg font-medium text-default-800">Shipping Address</h1>
                                                </div>
                                                <div class="px-4 py-4">
                                                    @if($order->address)
                                                        <h6 class="text-lg font-medium text-default-800 mb-2">
                                                            {{ $order->address->recipient_name }} ({{ $order->address->label }})
                                                        </h6>
                                                        <p class="text-base text-default-600 mb-6">
                                                            {{ $order->address->address_line }} <br>
                                                            {{ $order->address->city }}, {{ $order->address->province }}
                                                            {{ $order->address->postal_code }}</p>
                                                        <div class="">
                                                            <p class="text-base text-default-700 uppercase">Phone</p>
                                                            <p class="text-base text-default-800">
                                                                {{ $order->address->recipient_phone }}</p>
                                                        </div>
                                                    @else
                                                        <p class="text-sm text-default-500">Address information not available.
                                                        </p>
                                                    @endif
                                                </div>
                                            </div><!-- end card -->

                                            <div class="md:w-1/2 w-auto grow">
                                                <div class="px-4 py-3 border-b border-default-200">
                                                    <h1 class="text-lg font-medium text-default-800">Order Notes</h1>
                                                </div>
                                                <div class="px-4 py-4">
                                                    <p class="text-base text-default-600">
                                                        {{ $order->notes ?? 'No notes provided.' }}</p>
                                                </div>
                                            </div><!-- end card -->
                                        </div><!-- end flex -->
                                    </div><!-- end grid-col -->

                                    <div class="lg:col-span-4 col-span-1">
                                        @if($order->status == 'pending')
                                            <div class="border border-default-200 rounded-lg mb-4 p-4">
                                                <h4 class="text-lg font-medium text-default-800 mb-4">Payment Confirmation</h4>

                                                @if($order->payment)
                                                    <div class="bg-yellow-50 border border-yellow-200 rounded-md p-3 mb-3">
                                                        <p class="text-sm text-yellow-700">Payment proof uploaded. Waiting for
                                                            verification.</p>
                                                    </div>
                                                    <img src="{{ asset('storage/' . $order->payment->proof_image) }}"
                                                        class="w-full rounded-lg border border-default-200" alt="Payment Proof">
                                                @else
                                                    <div
                                                        class="bg-blue-50 border border-blue-200 dark:bg-default-50 rounded-md p-3 mb-4">
                                                        <p class="text-sm text-blue-700 dark:text-white mb-2">Please transfer
                                                            <strong>Rp
                                                                {{ number_format($order->total_amount, 0, ',', '.') }}</strong> to
                                                            one of the following accounts:</p>
                                                        <ul class="text-sm text-blue-800 dark:text-white space-y-1">
                                                            <li><strong>BCA:</strong> 1234567890 (Toko Sepatu)</li>
                                                            <li><strong>BRI:</strong> 0987654321 (Toko Sepatu)</li>
                                                            <li><strong>DANA:</strong> 081234567890 (Toko Sepatu)</li>
                                                        </ul>
                                                    </div>

                                                    <form action="{{ route('payment.store', $order->id) }}" method="POST"
                                                        enctype="multipart/form-data">
                                                        @csrf
                                                        <div class="space-y-3">
                                                            <div>
                                                                <label class="block text-sm font-medium text-default-700 mb-1">Bank
                                                                    Name</label>
                                                                <select name="bank_name"
                                                                    class="block w-full rounded-md py-2.5 px-4 text-default-800 text-sm focus:ring-transparent border-default-200 dark:bg-default-50"
                                                                    required>
                                                                    <option value="" disabled selected>Select Bank</option>
                                                                    <option value="BCA">BCA</option>
                                                                    <option value="BRI">BRI</option>
                                                                    <option value="DANA">DANA</option>
                                                                </select>
                                                            </div>
                                                            <div>
                                                                <label
                                                                    class="block text-sm font-medium text-default-700 mb-1">Account
                                                                    Name</label>
                                                                <input type="text" name="account_name"
                                                                    class="block w-full px-3 py-2 border border-default-300 rounded-md shadow-sm placeholder-default-400 focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary sm:text-sm dark:bg-default-50"
                                                                    placeholder="Nama akun yang membayar" required>
                                                            </div>
                                                            <div class="mb-2">
                                                                <div class="flex items-center justify-between mb-1">
                                                                    <label class="block text-sm font-medium text-default-700">Proof
                                                                        of Transfer</label>
                                                                    <p class="text-sm text-grey-700 dark:text-grey">(image max 2 MB)
                                                                    </p>
                                                                </div>
                                                                <input type="file" name="proof_image"
                                                                    class="w-full text-sm text-default-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100"
                                                                    required>
                                                            </div>
                                                            <button type="submit"
                                                                class="w-full bg-primary text-white py-2 rounded hover:bg-primary-700 transition">Confirm
                                                                Payment</button>
                                                        </div>
                                                    </form>
                                                @endif
                                            </div>
                                        @endif

                                        <div class="border border-default-200 rounded-lg">
                                            <div class="border-b border-default-200 flex divide-x divide-default-200">
                                                <div class="px-6 py-4 w-1/2">
                                                    <p class="text-default-700 uppercase mb-2">Order ID:</p>
                                                    <p class="text-default-800">{{ $order->invoice_number }}</p>
                                                </div>
                                                <div class="px-6 py-4 w-1/2">
                                                    <p class="text-default-700 uppercase mb-2">Payment Method:</p>
                                                    <p class="text-default-800">Bank Transfer</p>
                                                </div>
                                            </div>
                                            <div class="divide-y divide-default-200">
                                                <div class="p-4 flex justify-between">
                                                    <p class="text-default-700 w-1/2">Subtotal:</p>
                                                    <p class="text-default-800 w-1/2 text-end">Rp
                                                        {{ number_format($order->subtotal, 0, ',', '.') }}</p>
                                                </div>
                                                <div class="p-4 flex justify-between">
                                                    <p class="text-default-700 w-1/2">Shipping</p>
                                                    <p class="text-default-800 w-1/2 text-end">Rp
                                                        {{ number_format($order->shipping_cost, 0, ',', '.') }}</p>
                                                </div>
                                                <div class="p-4 flex justify-between">
                                                    <p class="text-default-700 w-1/2">Total</p>
                                                    <p class="text-default-800 w-1/2 text-end">Rp
                                                        {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- end grid-col -->
                                </div><!-- end grid -->
                            </div>

                            {{-- Review Section - Only show if order is completed --}}
                            @if($order->status == 'completed')
                                <div class="pt-10 border-t border-default-200 mt-10">
                                    <h3 class="text-xl font-semibold text-default-800 mb-6">
                                        <i class="ti ti-star mr-2"></i>Berikan Ulasan Produk
                                    </h3>

                                    @if(session('success'))
                                        <div
                                            class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                                            {{ session('success') }}
                                        </div>
                                    @endif

                                    @if(session('error'))
                                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                                            {{ session('error') }}
                                        </div>
                                    @endif

                                    <div class="space-y-6">
                                        @foreach($order->details as $detail)
                                            @php
                                                $existingReview = \App\Models\UlasanProduk::where('user_id', auth()->id())
                                                    ->where('produk_id', $detail->productVariant->product_id)
                                                    ->where('penjualan_id', $order->id)
                                                    ->first();
                                            @endphp
                                            <div class="border border-default-200 rounded-lg p-4">
                                                <div class="flex items-start gap-4 mb-4">
                                                    <img src="{{ $detail->productVariant->variantImage->first() ? asset('storage/' . $detail->productVariant->variantImage->first()->image_path) : asset('images/no-image.png') }}"
                                                        class="h-20 w-20 object-cover rounded">
                                                    <div>
                                                        <h4 class="font-semibold text-default-800">
                                                            {{ $detail->productVariant->product->name }}</h4>
                                                        <p class="text-sm text-default-500">
                                                            {{ $detail->productVariant->color_name }} - Size
                                                            {{ $detail->productVariant->size_number }}</p>
                                                    </div>
                                                </div>

                                                @if($existingReview)
                                                    {{-- Show existing review --}}
                                                    <div class="bg-default-50 rounded-lg p-4">
                                                        <div class="flex items-center gap-2 mb-2">
                                                            <div class="flex gap-0.5">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    <i
                                                                        class="ti ti-star-filled {{ $i <= $existingReview->rating ? 'text-yellow-400' : 'text-default-300' }}"></i>
                                                                @endfor
                                                            </div>
                                                            <span
                                                                class="text-sm text-default-600">{{ $existingReview->created_at->format('d M Y') }}</span>
                                                        </div>
                                                        @if($existingReview->title)
                                                            <h5 class="font-medium text-default-800 mb-1">{{ $existingReview->title }}</h5>
                                                        @endif
                                                        <p class="text-default-600">
                                                            {{ $existingReview->comment ?: 'Tidak ada komentar' }}</p>
                                                        @if($existingReview->fotoUlasan->count() > 0)
                                                            <div class="flex gap-2 mt-3">
                                                                @foreach($existingReview->fotoUlasan as $foto)
                                                                    <img src="{{ asset('storage/' . $foto->photo_url) }}"
                                                                        class="w-16 h-16 object-cover rounded">
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                        <p class="text-xs text-green-600 mt-2"><i class="ti ti-check mr-1"></i>Anda
                                                            sudah memberikan ulasan untuk produk ini</p>
                                                    </div>
                                                @else
                                                    {{-- Show review form --}}
                                                    <form action="{{ route('ulasan.store') }}" method="POST"
                                                        enctype="multipart/form-data" class="space-y-4">
                                                        @csrf
                                                        <input type="hidden" name="penjualan_id" value="{{ $order->id }}">
                                                        <input type="hidden" name="produk_id"
                                                            value="{{ $detail->productVariant->product_id }}">

                                                        <div>
                                                            <label class="block text-sm font-medium text-default-700 mb-2">Rating <span
                                                                    class="text-red-500">*</span></label>
                                                            <div class="flex gap-2" id="rating-{{ $detail->id }}">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    <button type="button" onclick="setRating({{ $detail->id }}, {{ $i }})"
                                                                        class="star-btn text-2xl text-default-300 hover:text-yellow-400 transition-colors"
                                                                        data-rating="{{ $i }}">
                                                                        <i class="ti ti-star-filled"></i>
                                                                    </button>
                                                                @endfor
                                                            </div>
                                                            <input type="hidden" name="rating" id="rating-input-{{ $detail->id }}"
                                                                value="" required>
                                                        </div>

                                                        <div>
                                                            <label class="block text-sm font-medium text-default-700 mb-1">Judul Ulasan
                                                                (Opsional)</label>
                                                            <input type="text" name="title"
                                                                class="block w-full px-3 py-2 border border-default-300 rounded-md shadow-sm placeholder-default-400 focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary sm:text-sm dark:bg-default-50"
                                                                placeholder="Contoh: Produk berkualitas!">
                                                        </div>

                                                        <div>
                                                            <label class="block text-sm font-medium text-default-700 mb-1">Komentar
                                                                (Opsional)</label>
                                                            <textarea name="comment" rows="3"
                                                                class="block w-full px-3 py-2 border border-default-300 rounded-md shadow-sm placeholder-default-400 focus:outline-none focus:ring-1 focus:ring-primary focus:border-primary sm:text-sm dark:bg-default-50"
                                                                placeholder="Bagikan pengalaman Anda dengan produk ini..."></textarea>
                                                        </div>

                                                        <div>
                                                            <label class="block text-sm font-medium text-default-700 mb-1">Foto
                                                                (Opsional, maks 5 foto)</label>
                                                            <input type="file" name="photos[]" multiple accept="image/*"
                                                                class="w-full text-sm text-default-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                                                            <p class="text-xs text-default-500 mt-1">Format: JPG, PNG. Maks 2MB per
                                                                foto.</p>
                                                        </div>

                                                        <button type="submit"
                                                            class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-primary-600 transition-colors font-medium">
                                                            <i class="ti ti-send mr-1"></i>Kirim Ulasan
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
        </div>
    </section>

    @include('layouts.shared/footer')

@endsection

@section('script')
    <script>
        function setRating(detailId, rating) {
            // Update hidden input
            document.getElementById('rating-input-' + detailId).value = rating;

            // Update star colors
            const container = document.getElementById('rating-' + detailId);
            const buttons = container.querySelectorAll('.star-btn');
            buttons.forEach((btn, index) => {
                if (index < rating) {
                    btn.classList.remove('text-default-300');
                    btn.classList.add('text-yellow-400');
                } else {
                    btn.classList.remove('text-yellow-400');
                    btn.classList.add('text-default-300');
                }
            });
        }
    </script>
@endsection