<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'DTR Management') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-gray-50 dark:bg-gray-900 font-sans antialiased">
    <!-- Hero -->
    <div
        class="relative overflow-hidden before:absolute before:top-0 before:start-1/2 before:bg-[url('https://preline.co/assets/svg/examples/polygon-bg-element.svg')] dark:before:bg-[url('https://preline.co/assets/svg/examples-dark/polygon-bg-element.svg')] before:bg-no-repeat before:bg-top before:bg-cover before:size-full before:-z-1 before:transform before:-translate-x-1/2">
        <div class="max-w-[85rem] mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-10">
            <!-- Announcement Banner -->
            <div class="flex justify-center">
                <a class="inline-flex items-center gap-x-2 bg-white dark:bg-neutral-800 border border-neutral-800 dark:border-neutral-400 text-sm text-neutral-800 dark:text-white p-1 ps-3 rounded-full transition hover:border-neutral-800 dark:hover:border-neutral-400 focus:outline-hidden focus:border-neutral-800 dark:focus:border-neutral-400"
                    href="#">
                    ⏱️ New Feature - Auto clock‑out reminder
                    <span
                        class="py-1.5 px-2.5 inline-flex justify-center items-center gap-x-2 rounded-full bg-neutral-200 dark:bg-neutral-600 font-semibold text-sm text-neutral-800 dark:text-neutral-200">
                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6" />
                        </svg>
                    </span>
                </a>
            </div>
            <!-- End Announcement Banner -->

            <!-- Title -->
            <div class="mt-5 max-w-2xl text-center mx-auto">
                <h1 class="block font-bold text-neutral-800 dark:text-neutral-200 text-4xl md:text-5xl lg:text-6xl">
                    DTR Management
                    <span
                        class="bg-clip-text bg-linear-to-tl from-fuchsia-500 to-violet-600 text-transparent">System</span>
                </h1>
            </div>
            <!-- End Title -->

            <div class="mt-5 max-w-3xl text-center mx-auto">
                <p class="text-lg text-neutral-600 dark:text-neutral-300">Easily track employee time‑in/out, manage work schedules, and generate accurate attendance reports — all in one place.</p>
            </div>

            <!-- Buttons -->
            <div class="mt-8 gap-3 flex justify-center">
                <a href="{{ route('filament.auth.auth.login') }}"
                   class="inline-flex justify-center items-center gap-x-3 text-center bg-linear-to-tl from-fuchsia-500 to-violet-600 hover:from-violet-600 hover:to-fuchsia-500 border border-transparent text-white text-sm font-medium rounded-md focus:outline-hidden focus:from-violet-600 focus:to-fuchsia-500 py-3 px-4">
                    Login
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </a>
                <a href="{{ route('filament.auth.auth.register') }}"
                   class="relative group p-2 ps-3 inline-flex items-center gap-x-2 text-sm font-mono rounded-lg bg-white dark:bg-neutral-800 border border-neutral-800 dark:border-neutral-400 text-neutral-800 dark:text-white shadow-2xs hover:bg-neutral-50 dark:hover:bg-neutral-700 focus:outline-hidden focus:bg-neutral-50 dark:focus:bg-neutral-700 disabled:opacity-50 disabled:pointer-events-none">
                    Register
                    <span class="flex justify-center items-center bg-neutral-200 dark:bg-neutral-600 rounded-md size-7">
                        <svg class="shrink-0 size-4 group-hover:rotate-6 transition" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1" />
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                        </svg>
                    </span>
                </a>
            </div>
            <!-- End Buttons -->

            <div class="mt-5 flex flex-col sm:flex-row justify-center items-center gap-1.5 sm:gap-3">
                <div class="flex flex-wrap gap-1 sm:gap-3">
                    <span class="text-sm text-neutral-600 dark:text-neutral-300">Secure & Fast:</span>
                    <span class="text-sm font-bold text-neutral-800 dark:text-neutral-200">Built with Laravel + Filament</span>
                </div>
                {{-- <svg class="hidden sm:block size-5 text-neutral-400 dark:text-neutral-500" width="16" height="16"
                    viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M6 13L10 3" stroke="currentColor" stroke-linecap="round" />
                </svg>
                <a class="inline-flex items-center gap-x-1 text-sm text-fuchsia-500 decoration-2 hover:underline focus:outline-hidden focus:underline font-medium"
                    href="#">
                    Documentation
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </a> --}}
            </div>
        </div>
    </div>
    <!-- End Hero -->
    @livewireScripts
</body>

</html>