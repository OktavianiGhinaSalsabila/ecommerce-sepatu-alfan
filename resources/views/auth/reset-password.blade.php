@include('layouts.shared/main')

<head>
    @include('layouts.shared/title-meta')

    @include('layouts.shared/head-css')
</head>


<body>
    <section class="sm:p-10 p-6 flex items-center lg:justify-start justify-center relative bg-no-repeat bg-cover min-h-screen bg-[url(/images/banner/banner-11.jpg)]">
        <div class="max-w-lg w-full xl:me-auto rounded-xl bg-white/80 backdrop-blur-2xl sm:p-10 p-6 h-full flex flex-col dark:bg-default-50/60 border-t-4 border-primary">
            <a href="{{ route('home') }}" class="block mb-10">
                <img class="h-10 block dark:hidden" src="/images/logo-dark.png" alt="">
                <img class="h-10 hidden dark:block" src="/images/logo.png" alt="">
            </a>
            <div class="my-auto">
                <div class="max-w-xl mx-auto">
                    <h4 class="text-default-900 text-2xl font-semibold mb-2">Reset Password</h4>
                    <p class="text-default-600">Enter your new password.</p>
                </div>

                <form method="POST" action="{{ route('password.update') }}" class="shrink mt-10">
                    @csrf
                    @method('put')
                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div class="mb-4">
                        <label for="email" class="block text-base/normal font-semibold text-default-800 mb-2">Email address</label>
                        <input class="block w-full rounded-md py-2.5 px-4 bg-transparent border-default-400/40 text-default-900 focus:outline-0 focus:ring-0" type="email" id="email" name="email" placeholder="Enter your email" value="{{ old('email', $request->email) }}" required autofocus>
                        @error('email')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block text-base/normal font-semibold text-default-800 mb-2">Password</label>
                        <input class="block w-full rounded-md py-2.5 px-4 bg-transparent border-default-400/40 text-default-900 focus:outline-0 focus:ring-0" type="password" id="password" name="password" placeholder="Enter your new password" required>
                        @error('password')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="block text-base/normal font-semibold text-default-800 mb-2">Confirm Password</label>
                        <input class="block w-full rounded-md py-2.5 px-4 bg-transparent border-default-400/40 text-default-900 focus:outline-0 focus:ring-0" type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your new password" required>
                        @error('password_confirmation')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col justify-center gap-4 mb-6">
                        <button type="submit" class="relative inline-flex items-center justify-center px-6 py-2.5 rounded-md text-base font-medium bg-primary text-white capitalize transition-all hover:bg-primary-700 w-full">Reset Password</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    @include('layouts.shared/footer-scripts')
</body>


    @include('layouts.shared/footer-scripts')

    @include('layouts.shared/theme-mode')

    @vite(['resources/js/auth.js'])
</body>
