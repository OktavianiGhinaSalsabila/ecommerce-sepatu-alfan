@php
    use App\Models\KategoriProduk;
    $KategoriProduk = KategoriProduk::all();

@endphp

<!-- Navbar  -->
<header class="fixed top-0 z-40 flex w-full items-center border-b border-default-100 bg-white transition-all duration-300 dark:bg-default-50 lg:top-8 [&.nav-sticky]:top-0 [&.nav-sticky]:shadow" id="navbar">
  <nav class="container flex h-16 items-center justify-between gap-4">
    <div class="flex items-center gap-4">
      <!-- Mobile Menu Toggle Button -->
      <button class="block lg:hidden" data-hs-overlay="#mobile-menu">
        <i class="ti ti-menu-2 text-2xl"></i>
      </button>

      <!-- Navbar Brand Logo -->
      <a href="{{ route('home') }}">
        <img src="/images/4.png" class="flex h-10 dark:hidden lg:h-12" alt="Brand Logo" />
        <img src="/images/4.png" class="hidden h-10 dark:flex lg:h-12" alt="Brand Logo" />
      </a>
    </div>

    <!-- Nevigation Menu -->
    <div class="relative mx-auto hidden flex-grow lg:block">
      <ul class="menu flex items-center justify-center">
        <!-- Home Menu -->
        <li class="menu-item">
          <div class="hs-dropdown relative inline-flex [--trigger:hover]">
            <a class="hs-dropdown-toggle inline-flex items-center rounded-full px-4 py-2 text-sm font-medium text-default-700 after:absolute after:inset-0 hover:text-primary hover:after:-bottom-10 lg:text-base" href="{{ route('home') }}">
              Home
            </a>


          </div>
        </li>

        <!-- Product Menu -->
        <li class="menu-item">
          <div class="hs-dropdown relative inline-flex [--placement:bottom] [--trigger:hover]">
            <a class="hs-dropdown-toggle inline-flex items-center rounded-full px-4 py-2 text-sm font-medium text-default-700 after:absolute after:inset-0 hover:text-primary hover:after:-bottom-10 lg:text-base" href="{{ route('produk') }}">
              Produk
            </a>
          </div>
        </li>

        <!-- Mega Menu -->
        <li class="menu-item">
          <div class="hs-dropdown relative inline-flex [--trigger:hover] [--auto-close:inside]">
            <a class="hs-dropdown-toggle inline-flex items-center whitespace-nowrap rounded-full px-4 py-2 text-sm font-medium text-default-700 after:absolute after:inset-0 hover:text-primary hover:after:-bottom-10 lg:text-base" href="#">
              Kategori <i data-lucide="chevron-down" class="ms-2 h-4 w-4"></i>
            </a>
            <div class="hs-dropdown-menu z-10 mt-4 hidden min-w-[200px] rounded-lg border border-default-100 bg-white p-1.5 opacity-0 shadow-md transition-[opacity,margin] hs-dropdown-open:opacity-100 dark:bg-default-50">
              <ul class="flex flex-col gap-1">
                @foreach ($KategoriProduk as $item)
                <li>
                  <a class="flex items-center rounded px-3 py-2 font-normal text-default-600 transition-all hover:bg-default-100 hover:text-default-700" href="{{ route('kategoriSepatu', $item->id)}}">{{ $item->nama_kategori }}</a>
                </li>
                @endforeach
              </ul>
    </div>

          </div>
        </li>

        <!-- Contact us Link -->
        <li class="menu-item">
          <div class="flex items-center">
            <a class="inline-flex items-center rounded-full px-4 py-2 text-sm font-medium text-default-700 hover:text-primary lg:text-base" href="{{ route('contact') }}">Kontak Kami</a>
          </div>
        </li>
      </ul>
    </div>

    <!-- Nav Link -->
    <ul class="flex items-center justify-center gap-4">
      <li class="menu-item flex lg:hidden">
        <a href="#" data-hs-overlay="#search-drawer" class="relative inline-flex h-10 w-10 flex-shrink-0 items-center justify-center gap-2 rounded-full bg-default-100 align-middle font-medium text-default-700 transition-all hover:text-primary">
          <i class="ti ti-search text-xl"></i>
        </a>
      </li>

      <li class="menu-item flex">
        <a href="{{ route('cart') }}" class="relative inline-flex h-10 w-10 flex-shrink-0 items-center justify-center gap-2 rounded-full bg-default-100 align-middle font-medium text-default-700 transition-all hover:text-primary">
          <i class="ti ti-shopping-bag text-xl"></i>
        </a>
      </li>

      <li class="menu-item hidden lg:flex">
        <a href="{{ route('wishlist') }}" class="relative inline-flex h-10 w-10 flex-shrink-0 items-center justify-center gap-2 rounded-full bg-default-100 align-middle font-medium text-default-700 transition-all hover:text-primary">
          <i class="ti ti-heart text-xl"></i>
        </a>
      </li>

      <li class="menu-item hidden lg:flex">
        <div class="hs-dropdown relative inline-flex [--placement:bottom-right] [--trigger:hover]">
          <a class="hs-dropdown-toggle inline-flex h-10 w-10 flex-shrink-0 items-center justify-center gap-2 rounded-full bg-default-100 align-middle font-medium text-default-700 transition-all after:absolute after:inset-0 hover:text-primary hover:after:-bottom-10" href="#">
            <i class="ti ti-user text-xl"></i>
          </a>

          <div class="hs-dropdown-menu z-10 mt-4 hidden min-w-[200px] overflow-hidden rounded-lg border border-default-100 bg-white pb-1.5 opacity-0 shadow transition-[opacity,margin] hs-dropdown-open:opacity-100 dark:bg-default-50">
            <ul class="flex flex-col gap-1">
              @auth
              <li class="border-b border-dashed border-default-200 bg-primary/10 p-4">
                <a href="{{ route('profile') }}" class="flex items-center gap-4">
                  <div class="relative">
                    <div class="rounded-full bg-default-200">
                      @if(Auth::user()->avatar)
                          <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="" class="h-10 w-10 rounded-full object-cover" />
                      @else
                          <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" alt="" class="h-10 w-10 rounded-full object-cover" />
                      @endif
                    </div>
                    <span class="absolute end-0 top-0 h-3 w-3 rounded-full border-2 border-white bg-green-400 dark:border-default-50"></span>
                  </div>
                  <div>
                    <h6 class="text-base text-primary">{{ Auth::user()->name }}</h6>
                    {{-- <small class="text-primary/80">User</small> --}}
                  </div>
                </a>
              </li>
              <li class="px-1.5">
                <a class="flex items-center rounded-md px-3 py-2 font-normal text-default-600 transition-all hover:bg-default-100 hover:text-default-700" href="{{ route('profile') }}"><i class="ti ti-user-circle me-2 text-lg"></i> My Account</a>
              </li>
              {{-- <li class="px-1.5">
                <a class="flex items-center rounded-md px-3 py-2 font-normal text-default-600 transition-all hover:bg-default-100 hover:text-default-700" href="{{ url('second' ,['admin', 'dashboard']) }}" target="_blank"><i class="ti ti-dashboard me-2 text-lg"></i> Become a
                  Seller</a>
              </li> --}}
              <li class="px-1.5">
                <a class="flex items-center rounded-md px-3 py-2 font-normal text-default-600 transition-all hover:bg-default-100 hover:text-default-700" href="{{ route('cart') }}"><i class="ti ti-shopping-cart me-2 text-lg"></i> Cart</a>
              </li>
              <li class="px-1.5">
                <a class="flex items-center rounded-md px-3 py-2 font-normal text-default-600 transition-all hover:bg-default-100 hover:text-default-700" href="{{ route('wishlist') }}"><i class="ti ti-heart me-2 text-lg"></i> Wishlist</a>
              </li>
              <li class="px-1.5">
                <form action="{{ route('logout') }}" method="post" style="display: inline;">
                    @csrf
                    <button class="flex items-center rounded-md px-3 py-2 font-normal text-default-600 transition-all hover:bg-red-500/10 hover:text-red-500 w-full">
                      <i class="ti ti-logout-2 me-2 text-lg"></i> Log Out</button>
                </form>
              </li>
              @endauth
              @guest
              <li class="px-1.5">
                <a class="flex items-center rounded-md px-3 py-2 font-normal text-default-600 transition-all hover:bg-default-100 hover:text-default-700" href="{{ route('login') }}"><i class="ti ti-login me-2 text-lg"></i> Login</a>
              </li>
              <li class="px-1.5">
                <a class="flex items-center rounded-md px-3 py-2 font-normal text-default-600 transition-all hover:bg-default-100 hover:text-default-700" href="{{ route('register') }}"><i class="ti ti-user-plus me-2 text-lg"></i> Register</a>
              </li>
              @endguest
            </ul>
          </div>
        </div>
      </li>
    </ul>
  </nav>
</header>

<!-- Mobile Sidebar Menu -->
<div id="mobile-menu" class="hs-overlay fixed left-0 top-0 z-60 hidden h-full w-full max-w-[270px] -translate-x-full transform border-e border-e-default-200 bg-white transition-all hs-overlay-open:translate-x-0 dark:bg-default-50" tabindex="-1">
  <div class="flex h-16 items-center justify-center border-b border-dashed border-b-default-200 transition-all duration-300">
    <a href="{{ route('home') }}">
      <img src="/images/4.png" class="flex h-10 dark:hidden lg:h-12" alt="Brand Logo" />
      <img src="/images/4.png" class="hidden h-10 dark:flex lg:h-12" alt="Brand Logo" />
    </a>
  </div>

  <div data-simplebar class="h-[calc(100%-4rem)] overflow-y-auto">
    <nav class="hs-accordion-group flex w-full flex-col flex-wrap p-4">
      <ul class="admin-menu flex w-full flex-col gap-1.5">
        <li class="menu-item hs-accordion">
          <a href="{{ route('home') }}" class="hs-accordion-toggle flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-accordion-active:bg-default-100">
            Home
          </a>
        </li>

        <li class="menu-item hs-accordion">
          <a href="{{ route('produk') }}" class="hs-accordion-toggle flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-accordion-active:bg-default-100">
            Product
          </a>
        </li>

        <li class="menu-item hs-accordion">
          <a href="javascript:void(0)" class="hs-accordion-toggle flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-accordion-active:bg-default-100">
            <i class="ti ti-clipboard-text text-xl"></i>
            Kategori
            <i class="ti ti-chevron-right ms-auto text-sm transition-all hs-accordion-active:rotate-90"></i>
          </a>

          <div class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300">
            <ul class="mt-2 flex flex-col gap-2">
              @foreach ($KategoriProduk as $item)
                <li>
                  <a class="flex items-center rounded px-3 py-2 font-normal text-default-600 transition-all hover:bg-default-100 hover:text-default-700" href="{{ url('second', ['account', 'profile']) }}">{{ $item->nama_kategori }}</a>
                </li>
                @endforeach
              </li>
            </ul>
          </div>
        </li>

        <li class="menu-item">
          <a class="flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-collapse-open:bg-default-100" href="{{ route('contact') }}">
            <i class="ti ti-phone-call text-xl"></i>
            Contact Us
          </a>
        </li>

        <li class="px-4 py-2 text-sm font-medium text-default-600">Account</li>

        <li class="menu-item">
          <a class="flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-collapse-open:bg-default-100" href="{{ route('profile') }}">
            <i class="ti ti-user-circle text-xl"></i>
            Personal Info
          </a>
        </li>

        <li class="menu-item hs-accordion" id="mobile-menu-order">
          <a href="{{ route('orders') }}" class="hs-accordion-toggle flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-accordion-active:bg-default-100">
            <i class="ti ti-box text-xl"></i>
            My Orders
          </a>
        </li>

        <li class="menu-item">
          <a class="flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-collapse-open:bg-default-100" href="{{ route('alamat') }}">
            <i class="ti ti-map-pin text-xl"></i>
            My Addresses
          </a>
        </li>

        {{-- <li class="menu-item">
          <a class="flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-collapse-open:bg-default-100" href="{{ url('second', ['account', 'wallet']) }}">
            <i class="ti ti-wallet text-xl"></i>
            Wallet
          </a>
        </li> --}}

        <li class="menu-item">
          <a class="flex items-center gap-x-3.5 rounded-full px-5 py-3 text-sm font-medium text-default-700 transition-all hover:bg-default-100 hs-collapse-open:bg-default-100" href="{{ route('setting') }}">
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
    </nav>
  </div>
</div>

<!-- Mobile Search Drawer -->
<div id="search-drawer" class="hs-overlay fixed inset-x-0 bottom-0 z-60 hidden h-full w-full max-w-full translate-y-full transform bg-white transition-all duration-300 hs-overlay-open:translate-y-0 dark:bg-default-50" tabindex="-1">
  <div class="flex h-16 items-center justify-between gap-4 border-b border-dashed border-default-200 px-4 transition-all duration-300">
    <button type="button" class="inline-flex h-10 w-10 flex-shrink-0 items-center justify-center gap-2 rounded-full bg-default-100 align-middle font-medium text-default-700 transition-all hover:text-primary" data-hs-overlay="#search-drawer">
      <i class="ti ti-x text-xl"></i>
    </button>

    <form class="relative mx-auto flex w-full">
      <input id="data-input" type="search" placeholder="Search for items..." class="w-full rounded-lg border-none bg-default-100 py-3 pe-6 ps-12 text-sm text-default-900 transition placeholder:text-default-600 focus:outline-none focus:ring-transparent" />
      <button type="button" aria-label="Click here to search input data" class="absolute inset-y-0 start-2 z-10 flex h-full w-10 shrink-0 cursor-default items-center justify-center focus:outline-none">
        <i data-lucide="search" class="h-5 w-5"></i>
      </button>
    </form>
  </div>

  <div class="">
    <div class="p-4 lg:p-8">
      <h4 class="text-base font-medium text-default-900">Recent</h4>
    </div>
    <div class="mb-4 px-4 pb-4">
      <div class="flex flex-col gap-2">
        <div id="close" class="flex items-center gap-2 rounded-md bg-default-100 px-4 py-3">
          <i class="ti ti-clock shrink text-lg text-default-700"></i>
          <span class="inline-block grow text-base font-medium text-default-700 transition-all hover:text-default-900">Fruits</span>
          <div class="flex items-center gap-2">
            <a href="#">
              <i class="ti ti-arrow-up-right-circle align-middle text-lg text-default-700 transition-all hover:text-default-950"></i>
            </a>
            <span class="shrink" data-hs-remove-element="#close" role="button">
              <i class="ti ti-x align-middle text-lg text-default-700 hover:text-red-500"></i>
            </span>
          </div>
        </div>
        <div id="close-two" class="flex items-center gap-2 rounded-md bg-default-100 px-4 py-3">
          <i class="ti ti-clock shrink text-lg text-default-700"></i>
          <span class="inline-block grow text-base font-medium text-default-700 transition-all hover:text-default-900">Fresh Vegetables</span>
          <div class="flex items-center gap-2">
            <a href="#">
              <i class="ti ti-arrow-up-right-circle align-middle text-lg text-default-700 transition-all hover:text-default-950"></i>
            </a>
            <span class="shrink" data-hs-remove-element="#close-two" role="button">
              <i class="ti ti-x align-middle text-lg text-default-700 hover:text-red-500"></i>
            </span>
          </div>
        </div>
        <div id="close-three" class="flex items-center gap-2 rounded-md bg-default-100 px-4 py-3">
          <i class="ti ti-clock shrink text-lg text-default-700"></i>
          <span class="inline-block grow text-base font-medium text-default-700 transition-all hover:text-default-900">Nuts And Berries</span>
          <div class="flex items-center gap-2">
            <a href="#">
              <i class="ti ti-arrow-up-right-circle align-middle text-lg text-default-700 transition-all hover:text-default-950"></i>
            </a>
            <span class="shrink" data-hs-remove-element="#close-three" role="button">
              <i class="ti ti-x align-middle text-lg text-default-700 hover:text-red-500"></i>
            </span>
          </div>
        </div>
        <div id="close-four" class="flex items-center gap-2 rounded-md bg-default-100 px-4 py-3">
          <i class="ti ti-clock shrink text-lg text-default-700"></i>
          <span class="inline-block grow text-base font-medium text-default-700 transition-all hover:text-default-900">Best Instructors</span>
          <div class="flex items-center gap-2">
            <a href="#">
              <i class="ti ti-arrow-up-right-circle align-middle text-lg text-default-700 transition-all hover:text-default-950"></i>
            </a>
            <span class="shrink" data-hs-remove-element="#close-four" role="button">
              <i class="ti ti-x align-middle text-lg text-default-700 hover:text-red-500"></i>
            </span>
          </div>
        </div>
        <div id="close-five" class="flex items-center gap-2 rounded-md bg-default-100 px-4 py-3">
          <i class="ti ti-clock shrink text-lg text-default-700"></i>
          <span class="inline-block grow text-base font-medium text-default-700 transition-all hover:text-default-900">Contact</span>
          <div class="flex items-center gap-2">
            <a href="#">
              <i class="ti ti-arrow-up-right-circle align-middle text-lg text-default-700 transition-all hover:text-default-950"></i>
            </a>
            <span class="shrink" data-hs-remove-element="#close-five">
              <i class="ti ti-x align-middle text-lg text-default-700 hover:text-red-500"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
