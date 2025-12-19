<div class="hidden lg:block">
    <div class="rounded-lg bg-default-50 p-4 dark:bg-default-100">
        <div class="py-8 text-center">
            @if (Auth::user()->avatar)
                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="dashboard"
                    class="mx-auto h-28 w-28 rounded-full object-cover" />
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random"
                    alt="dashboard" class="mx-auto h-28 w-28 rounded-full object-cover" />
            @endif
            <h3 class="mt-2 text-xl font-medium text-default-900">{{ Auth::user()->name }}</h3>
        </div>

        <div class="hs-accordion-group">
            <ul class="admin-menu flex w-full flex-col gap-1.5">
                <li class="menu-item">
                    <a class="flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-accordion-active:bg-default-100"
                        href="{{ route('profile') }}">
                        <i class="ti ti-smart-home text-xl"></i>
                        Personal Info
                    </a>
                </li>

                <li class="menu-item">
                    <a class="flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-accordion-active:bg-default-100"
                        href="{{ route('orders') }}">
                        <i class="ti ti-box text-xl"></i>
                        My Orders
                    </a>
                </li>

                <li class="menu-item">
                    <a class="flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-accordion-active:bg-default-100"
                        href="{{ route('alamat') }}">
                        <i class="ti ti-map-pin text-xl"></i>
                        My Address
                    </a>
                </li>

                {{-- <li class="menu-item">
                    <a class="flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-accordion-active:bg-default-100"
                        href="{{ url('second', ['account', 'wallet']) }}">
                        <i class="ti ti-wallet text-xl"></i>
                        Wallet
                    </a>
                </li> --}}

                <li class="menu-item">
                    <a class="flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-accordion-active:bg-default-100"
                        href="{{ route('setting') }}">
                        <i class="ti ti-settings text-xl"></i>
                        Settings
                    </a>
                </li>

                <li class="menu-item">
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit"
                            class="flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-accordion-active:bg-default-100">
                            <i class="ti ti-user text-xl"></i>
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
