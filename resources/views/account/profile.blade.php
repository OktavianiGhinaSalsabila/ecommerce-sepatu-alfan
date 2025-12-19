@extends('layouts.base')

@section('content')

@include('layouts.shared.navbar')

@include('layouts.shared.mobile-nav')

{{-- @include('layouts.shared.page-title' ,['subtitle' => 'Pages', 'title' => 'Profile']) --}}

<section class="lg:py-12 mt-20">
    <div class="container">
        <div class="grid lg:grid-cols-5 gap-6">
            @include('layouts.shared.account-menu')

            <div class="lg:col-span-4">
                <div class="border border-default-200 rounded-lg p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl font-semibold text-default-900">Personal Information</h3>
                            <a href="{{ route('setting') }}" class="inline-flex items-center justify-center rounded-lg bg-primary/10 px-4 py-2 text-center text-sm font-medium text-primary shadow-sm transition-all duration-200 hover:bg-primary hover:text-white">
                                <i class="ti ti-edit me-2"></i> Edit Profile
                            </a>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div class="border border-default-200 rounded-lg p-6">
                                <h5 class="text-lg font-medium text-default-950 mb-4">Contact Details</h5>
                                <div class="space-y-4">
                                    <div>
                                        <p class="text-sm text-default-600 mb-1">Full Name</p>
                                        <p class="text-base font-medium text-default-900">{{ Auth::user()->name }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-default-600 mb-1">Email Address</p>
                                        <p class="text-base font-medium text-default-900">{{ Auth::user()->email }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-default-600 mb-1">Phone Number</p>
                                        <p class="text-base font-medium text-default-900">{{ Auth::user()->phone_number ?? 'Not set' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="border border-default-200 rounded-lg p-6">
                                <h5 class="text-lg font-medium text-default-950 mb-4">Account Info</h5>
                                <div class="space-y-4">
                                    <div>
                                        <p class="text-sm text-default-600 mb-1">Member Since</p>
                                        <p class="text-base font-medium text-default-900">{{ Auth::user()->created_at->format('d M Y') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-default-600 mb-1">Status</p>
                                        <span class="inline-flex items-center gap-x-1.5 py-1 px-3 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('layouts.shared.footer')

@endsection
