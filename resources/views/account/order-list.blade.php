@extends('layouts.base')

@section('content')

    @include('layouts.shared.navbar')

    @include('layouts.shared.mobile-nav')

    {{-- @include('layouts.shared/page-title' ,['subtitle' => 'Pages', 'title' => 'Order List']) --}}

    <section class="lg:py-12 pt-6 mt-20">
        <div class="container">
            <div class="grid lg:grid-cols-5 gap-6">
                @include('layouts.shared.account-menu')

                <div class="col-span-1 lg:col-span-4">
                    <div class="border border-default-200 rounded-lg">
                        <div class="px-6 py-4">
                            <h2 class="text-xl font-semibold text-default-800 capitalize">Order History</h2>
                        </div>
                        <div class="">
                            <div class="overflow-x-auto">
                                <div class="grid grid-cols-1 align-middle">
                                    <div class="border-t border-dashed border-default-200 relative overflow-x-auto">
                                        <table
                                            class="min-w-full border-y border-dashed border-default-200 divide-y divide-dashed divide-default-200">
                                            <thead>
                                                <tr class="text-start bg-default-100">
                                                    <th
                                                        class="px-6 py-3 text-start text-base font-semibold text-default-800 min-w-32">
                                                        Order ID</th>
                                                    <th
                                                        class="px-6 py-3 text-start text-base font-semibold text-default-800">
                                                        Date</th>
                                                    <th
                                                        class="px-6 py-3 text-start text-base font-semibold text-default-800">
                                                        Total</th>
                                                    <th
                                                        class="px-6 py-3 text-start text-base font-semibold text-default-800 min-w-[10rem]">
                                                        Status</th>
                                                    <th
                                                        class="px-6 py-3 text-end text-base font-semibold text-default-800 min-w-[10rem]">
                                                        Action</th>
                                                </tr>
                                            </thead><!-- end t-head -->
                                            <tbody class="divide-y divide-dashed divide-default-200">
                                                @forelse ($orders as $order)
                                                    <tr>
                                                        <td
                                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-default-800">
                                                            {{ $order->invoice_number }}</td>
                                                        <td
                                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-default-800">
                                                            {{ $order->created_at->format('d M, Y') }}</td>
                                                        <td
                                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-default-800">
                                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                                            ({{ $order->details->count() }} Products)</td>
                                                        <td class="px-6 py-4">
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
                                                                class="inline-flex items-center gap-1 py-1 px-3 rounded-lg text-xs font-medium {{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                                                        </td>
                                                        <td
                                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-primary text-end">
                                                            <a href="{{ route('orders.show', $order->id) }}">View Details</a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="5" class="px-6 py-4 text-center text-sm text-default-500">
                                                            No orders found.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody><!-- end t-body -->
                                        </table><!-- end table -->
                                    </div>
                                </div>
                            </div><!-- end overflo-x-auto -->
                        </div><!-- order-detail-item -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('layouts.shared.footer')

@endsection