@extends('layouts.admin')

@section('content')

<div class="space-y-6 p-6">

    @include('layouts.shared.admin-page-title', ['subtitle' => 'Admin', 'title' => 'Dashboard'])

    <div class="grid lg:grid-cols-4 sm:grid-cols-2 gap-6">
        <div class="rounded-lg border border-default-200 bg-white dark:bg-default-50 overflow-hidden">
            <div class="p-5">
                <div class="flex gap-4">
                    <div class="grow">
                        <h6 class="text-base font-medium text-default-600s">Total Pesanan</h6>
                        <h4 class="my-3 text-2xl font-semibold text-default-900">{{ $totalOrders }}</h4>
                        {{-- <p class="text-sm font-medium text-primary"><i class="ti ti-trending-up text-base align-middle"></i> 50% Increase</p> --}}
                    </div>
                    <div class="shrink h-14 w-14 inline-flex items-center justify-center bg-blue-500/20 text-blue-500 rounded-md">
                        <i class="ti ti-shopping-bag text-3xl"></i>
                    </div>
                </div>
            </div>
        </div><!-- end grid-col -->

        <div class="rounded-lg border border-default-200 bg-white dark:bg-default-50 overflow-hidden">
            <div class="p-5">
                <div class="flex gap-4">
                    <div class="grow">
                        <h6 class="text-base font-medium text-default-600s">Total Produk</h6>
                        <h4 class="my-3 text-2xl font-semibold text-default-900">{{ $totalProducts }}</h4>
                        {{-- <p class="text-sm font-medium text-red-500"><i class="ti ti-trending-down text-base align-middle"></i> 2% Decrease</p> --}}
                    </div>
                    <div class="shrink h-14 w-14 inline-flex items-center justify-center bg-primary/20 text-primary rounded-md">
                        <i class="ti ti-package text-3xl"></i>
                    </div>
                </div>
            </div>
        </div><!-- end grid-col -->

        <div class="rounded-lg border border-default-200 bg-white dark:bg-default-50 overflow-hidden">
            <div class="p-5">
                <div class="flex gap-4">
                    <div class="grow">
                        <h6 class="text-base font-medium text-default-600s">Total Pelanggan</h6>
                        <h4 class="my-3 text-2xl font-semibold text-default-900">{{ $totalCustomers }}</h4>
                        {{-- <p class="text-sm font-medium text-primary"><i class="ti ti-trending-up text-base align-middle"></i> 50% Increase</p> --}}
                    </div>
                    <div class="shrink h-14 w-14 inline-flex items-center justify-center bg-yellow-500/20 text-yellow-500 rounded-md">
                        <i class="ti ti-users text-3xl"></i>
                    </div>
                </div>
            </div>
        </div><!-- end grid-col -->

        <div class="rounded-lg border border-default-200 bg-white dark:bg-default-50 overflow-hidden">
            <div class="p-5">
                <div class="flex gap-4">
                    <div class="grow">
                        <h6 class="text-base font-medium text-default-600s">Total Pendapatan</h6>
                        <h4 class="my-3 text-2xl font-semibold text-default-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                        {{-- <p class="text-sm font-medium text-primary"><i class="ti ti-trending-up text-base align-middle"></i> 44% Increase</p> --}}
                    </div>
                    <div class="shrink h-14 w-14 inline-flex items-center justify-center bg-cyan-500/20 text-cyan-500 rounded-md">
                        <i class="ti ti-report-money text-3xl"></i>
                    </div>
                </div>
            </div>
        </div><!-- end grid-col -->
    </div><!-- end grid -->

    {{-- <div class="grid xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2">
            <div class="rounded-lg border border-default-200 bg-white dark:bg-default-50">
                <div class="px-6 py-4 flex items-center justify-between gap-4">
                    <h5 class="grow text-lg font-medium text-default-900">Revenue</h5>
                    <div class="relative">
                        <select id="all-select-categories" data-hs-select='{
                              "toggleTag": "<button type=\"button\"></button>",
                              "toggleClasses": "hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 block w-full rounded-full py-2 ps-4 pe-10 text-default-900 text-sm focus:ring-transparent border border-default-200 transition-all duration-300 hover:bg-default-100 before:absolute before:inset-0 before:z-[1]",
                              "dropdownClasses": "mt-2 z-50 min-w-[200px] max-h-[300px] p-1.5 space-y-0.5 bg-white border border-default-200 rounded-lg overflow-hidden overflow-y-auto end-0 dark:bg-default-50",
                              "optionClasses": "py-2 px-3 w-full text-sm text-default-800 cursor-pointer rounded-md hover:bg-default-100 focus:outline-none focus:bg-default-100",
                              "optionTemplate": "<div class=\"flex justify-between items-center w-full\"><span data-title></span><span class=\"hidden hs-selected:block\"><i class=\"ti ti-checks text-lg flex-shrink-0 text-primary\" /></i></span></div>"
                              }' class="hidden">
                            <option>Today</option>
                            <option>Yesterday</option>
                            <option>Last 7 Days</option>
                            <option>Last 30 Days</option>
                            <option>This Month</option>
                            <option>Last Month</option>
                        </select>

                        <div class="absolute -inset-y-0 start-auto end-3 flex items-center">
                            <i class="ti ti-chevron-down shrink text-base/none"></i>
                        </div>
                    </div><!-- End Select -->
                </div>
                <div class="bg-default-100 px-5 py-3 border-y border-dashed border-default-200">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center">
                            <div class="inline-flex items-center justify-center gap-2">
                                <i class="ti ti-chart-bar text-base text-primary"></i>
                                <p class="text-default-600 font-medium">Net Profit</p>
                            </div>
                            <h3 class="text-default-900 text-xl font-semibold mt-2">$41,512k</h3>
                        </div>
                        <div class="text-center">
                            <div class="inline-flex items-center justify-center gap-2">
                                <i class="ti ti-playstation-circle text-base text-primary"></i>
                                <p class="text-default-600 font-medium">Net Profit</p>
                            </div>
                            <h3 class="text-default-900 text-xl font-semibold mt-2">$41,512k</h3>
                        </div>
                    </div>
                </div>
                <div class="px-5 pb-5">
                    <div id="revenue_report" class="apex-charts"></div>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-default-200 bg-white dark:bg-default-50 overflow-hidden">
            <div class="px-6 py-4 flex items-center justify-between gap-4">
                <h5 class="grow text-lg font-medium text-default-900">Total Sales</h5>
                <div class="shrink hs-dropdown relative [--placement:bottom-right] group">
                    <button type="button" class="hs-dropdown-toggle h-8 w-8 inline-flex items-center justify-center bg-default-950/5 border border-default-200 rounded-full text-base group-[&.open]:rotate-90 transition-all duration-500"><i class="ti ti-dots-vertical"></i></button>

                    <div class="hs-dropdown-menu hs-dropdown-open:opacity-100 min-w-[180px] transition-[opacity,margin] mt-4 opacity-0 z-10 bg-white dark:bg-default-50 shadow-lg rounded-lg border border-default-100 p-1.5 hidden">
                        <ul class="flex flex-col gap-1">
                            <li>
                                <a class="flex items-center font-normal text-default-600 py-2 px-3 transition-all hover:text-default-700 hover:bg-default-400/10 rounded" href="#">Action</a>
                            </li>
                            <li>
                                <a class="flex items-center font-normal text-default-600 py-2 px-3 transition-all hover:text-default-700 hover:bg-default-400/10 rounded" href="#">Another Action</a>
                            </li>
                            <li>
                                <a class="flex items-center font-normal text-default-600 py-2 px-3 transition-all hover:text-default-700 hover:bg-default-400/10 rounded" href="#">Something else here</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="p-5 border-t border-dashed border-default-200">
                <div id="ana_device" class="apex-charts py-3.5"></div>
            </div>
            <div class="flex flex-col">
                <div class="overflow-x-auto -mb-2">
                    <div class="inline-block min-w-full">
                        <div class="overflow-hidden">
                            <table class="min-w-full border-t border-dashed border-default-200">
                                <tbody>
                                    <!-- Product 1 -->
                                    <tr class="bg-white border-b border-dashed border-default-200 dark:bg-default-50">
                                        <td class="px-2 py-2.5 text-sm font-medium text-default-900 whitespace-nowrap">
                                            Nuts & Berries
                                        </td>
                                        <td class="px-2 py-2.5 text-sm text-default-500 whitespace-nowrap">
                                            1843
                                        </td>
                                        <td class="px-2 py-2.5 text-sm text-default-500 whitespace-nowrap">
                                            -3
                                        </td>
                                        <td class="px-2 py-2.5 text-sm text-default-500 whitespace-nowrap">
                                            -12
                                        </td>
                                    </tr>
                                    <!-- Product 2 -->
                                    <tr class="bg-white border-b border-dashed border-default-200 dark:bg-default-50">
                                        <td class="px-2 py-2.5 text-sm font-medium text-default-900 whitespace-nowrap">
                                            Vegetables
                                        </td>
                                        <td class="px-2 py-2.5 text-sm text-default-500 whitespace-nowrap">
                                            2543
                                        </td>
                                        <td class="px-2 py-2.5 text-sm text-default-500 whitespace-nowrap">
                                            -5
                                        </td>
                                        <td class="px-2 py-2.5 text-sm text-default-500 whitespace-nowrap">
                                            -2
                                        </td>
                                    </tr>
                                    <!-- Product 2 -->
                                    <tr class="bg-white dark:bg-default-50">
                                        <td class="px-2 py-2.5 text-sm font-medium text-default-900 whitespace-nowrap">
                                            Fruits
                                        </td>
                                        <td class="px-2 py-2.5 text-sm text-default-500 whitespace-nowrap">
                                            3654
                                        </td>
                                        <td class="px-2 py-2.5 text-sm text-default-500 whitespace-nowrap">
                                            -5
                                        </td>
                                        <td class="px-2 py-2.5 text-sm text-default-500 whitespace-nowrap">
                                            -6
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- end grid -->

    <div class="flex items-center justify-between gap-6">
        <h2 class="text-xl font-semibold text-default-900">Top Selling Products</h2>
        <a href="{{ url('second', ['products','admin-list']) }}" class="py-[5px] px-4 inline-block font-semibold tracking-wide align-middle duration-500 text-sm text-center bg-primary hover:bg-primary-700 border-primary hover:border-primary-700 text-white rounded">View All <i class="ti ti-chevron-right"></i></a>
    </div>

    <div class="grid xl:grid-cols-6 md:grid-cols-2 grid-cols-1 gap-6">
        <div class="border border-default-200 rounded-lg">
            <div class="p-5 relative">
                <div class="absolute top-4 end-4">
                    <a href="#" class="inline-flex items-center justify-center bg-default-100 text-default-900 rounded-full h-10 w-10"><i class="ti ti-shopping-cart text-lg"></i></a>
                </div>

                <div class="text-center">
                    <img src="/images/product/1.png" alt="" class="flex mx-auto my-4">
                    <h6 class="font-semibold text-xl text-default-900 mb-1">Banana</h6>
                    <h4 class="font-medium text-base text-primary mb-2">$14.99 <span class="text-default-600 text-sm line-through">$20.99</span> </h4>
                </div>

                <div class="flex items-center justify-center gap-2">
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-half-filled text-lg text-yellow-400"></i></button>
                </div>
            </div>
        </div><!-- end grid-cols -->

        <div class="border border-default-200 rounded-lg">
            <div class="p-5 relative">
                <div class="absolute top-4 end-4">
                    <a href="#" class="inline-flex items-center justify-center bg-default-100 text-default-900 rounded-full h-10 w-10"><i class="ti ti-shopping-cart text-lg"></i></a>
                </div>

                <div class="text-center">
                    <img src="/images/product/2.png" alt="" class="flex mx-auto my-4">
                    <h6 class="font-semibold text-xl text-default-900 mb-1">Cashew Nut</h6>
                    <h4 class="font-medium text-base text-primary mb-2">$18.96 <span class="text-default-600 text-sm line-through">$32.86</span> </h4>
                </div>

                <div class="flex items-center justify-center gap-2">
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                </div>
            </div>
        </div><!-- end grid-cols -->

        <div class="border border-default-200 rounded-lg">
            <div class="p-5 relative">
                <div class="absolute top-4 end-4">
                    <a href="#" class="inline-flex items-center justify-center bg-default-100 text-default-900 rounded-full h-10 w-10"><i class="ti ti-shopping-cart text-lg"></i></a>
                </div>

                <div class="text-center">
                    <img src="/images/product/3.png" alt="" class="flex mx-auto my-4">
                    <h6 class="font-semibold text-xl text-default-900 mb-1">Grapes</h6>
                    <h4 class="font-medium text-base text-primary mb-2">$29.48 <span class="text-default-600 text-sm line-through">$36.72</span> </h4>
                </div>

                <div class="flex items-center justify-center gap-2">
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                </div>
            </div>
        </div><!-- end grid-cols -->

        <div class="border border-default-200 rounded-lg">
            <div class="p-5 relative">
                <div class="absolute top-4 end-4">
                    <a href="#" class="inline-flex items-center justify-center bg-default-100 text-default-900 rounded-full h-10 w-10"><i class="ti ti-shopping-cart text-lg"></i></a>
                </div>

                <div class="text-center">
                    <img src="/images/product/4.png" alt="" class="flex mx-auto my-4">
                    <h6 class="font-semibold text-xl text-default-900 mb-1">Banana Chips</h6>
                    <h4 class="font-medium text-base text-primary mb-2">$20.68 <span class="text-default-600 text-sm line-through">$40.88</span> </h4>
                </div>

                <div class="flex items-center justify-center gap-2">
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-half-filled text-lg text-yellow-400"></i></button>
                </div>
            </div>
        </div><!-- end grid-cols -->

        <div class="border border-default-200 rounded-lg">
            <div class="p-5 relative">
                <div class="absolute top-4 end-4">
                    <a href="#" class="inline-flex items-center justify-center bg-default-100 text-default-900 rounded-full h-10 w-10"><i class="ti ti-shopping-cart text-lg"></i></a>
                </div>

                <div class="text-center">
                    <img src="/images/product/5.png" alt="" class="flex mx-auto my-4">
                    <h6 class="font-semibold text-xl text-default-900 mb-1">Protinex Powder</h6>
                    <h4 class="font-medium text-base text-primary mb-2">$68.66 <span class="text-default-600 text-sm line-through">$96.34</span> </h4>
                </div>

                <div class="flex items-center justify-center gap-2">
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-half-filled text-lg text-yellow-400"></i></button>
                </div>
            </div>
        </div><!-- end grid-cols -->

        <div class="border border-default-200 rounded-lg">
            <div class="p-5 relative">
                <div class="absolute top-4 end-4">
                    <a href="#" class="inline-flex items-center justify-center bg-default-100 text-default-900 rounded-full h-10 w-10"><i class="ti ti-shopping-cart text-lg"></i></a>
                </div>

                <div class="text-center">
                    <img src="/images/product/6.png" alt="" class="flex mx-auto my-4">
                    <h6 class="font-semibold text-xl text-default-900 mb-1">Nuts And Berries</h6>
                    <h4 class="font-medium text-base text-primary mb-2">$48.96 <span class="text-default-600 text-sm line-through">$38.49</span> </h4>
                </div>

                <div class="flex items-center justify-center gap-2">
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-filled text-lg text-yellow-400"></i></button>
                    <button><i class="ti ti-star-half-filled text-lg text-yellow-400"></i></button>
                </div>
            </div>
        </div><!-- end grid-cols -->
    </div><!-- end grid --> --}}

    <div class="border border-default-200 rounded-lg bg-white dark:bg-default-50 h-fit">
        <div class="flex items-center justify-between py-4 px-5">
            <h4 class="text-lg font-medium text-default-950 capitalize">Pesanan Terbaru</h4>
        </div>
        <div class="border-t border-dashed border-default-200">
            <div class="overflow-x-auto">
                <div class="min-w-full inline-block align-middle">
                    <div class="overflow-hidden">
                        <table class="min-w-full divide-y divide-default-200">
                            <thead class="bg-default-100">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-default-600 uppercase">No. Invoice</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-default-600 uppercase">Pelanggan</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-default-600 uppercase">Tanggal</th>
                                    <th scope="col" class="px-6 py-3 text-start text-xs font-medium text-default-600 uppercase">Total</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-default-600 uppercase">Status</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-default-600 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-default-200">
                                @forelse($recentOrders as $order)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-default-800">{{ $order->invoice_number }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-default-800">{{ $order->user->name ?? 'Guest' }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-default-800">{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-default-800">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                            @php
                                                $statusColor = match($order->status) {
                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                    'paid' => 'bg-blue-100 text-blue-800',
                                                    'processing' => 'bg-indigo-100 text-indigo-800',
                                                    'shipped' => 'bg-purple-100 text-purple-800',
                                                    'completed' => 'bg-green-100 text-green-800',
                                                    'cancelled' => 'bg-red-100 text-red-800',
                                                    default => 'bg-gray-100 text-gray-800'
                                                };
                                            @endphp
                                            <span class="px-3 py-1 text-xs font-medium rounded-md {{ $statusColor }}">{{ ucfirst($order->status) }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                            <a href="{{ route('penjualan.show', $order->id) }}" class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-primary/10 text-primary hover:bg-primary hover:text-white transition-all duration-200" title="Detail">
                                                <i class="ti ti-alert-circle text-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-sm text-default-500">Belum ada pesanan terbaru.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div><!-- end card-body -->
    </div><!-- end card -->
</div>

@endsection

@section('script')
  @vite(['resources/js/admin-dashboard.js'])
@endsection
