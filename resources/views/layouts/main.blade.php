<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>KupujemProdajem</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <script src="https://unpkg.com/heroicons@2.0.18/dist/heroicons.js"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    {{-- HEADER --}}
    <header class="bg-white shadow mb-6">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">

            {{-- Logo --}}
            <h1 class="text-2xl font-bold">
                <a href="/" class="hover:text-blue-600">
                    Kupujem&Prodajem™
                </a>
            </h1>

            {{-- Navigacija --}}
            <nav class="flex items-center gap-4">

                @guest
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline">
                        Prijavi se
                    </a>

                    <a href="{{ route('register') }}" class="text-green-600 hover:underline">
                        Registruj se
                    </a>

                @else

                    {{-- ADMIN DASHBOARD IKONICA --}}
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           title="Admin panel"
                           class="text-gray-700 hover:text-blue-600">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.5"
                                 stroke="currentColor"
                                 class="w-6 h-6">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M6 13.5V3.75m0 9.75a1.5 1.5 0 0 1 0 3m0-3a1.5 
                                         1.5 0 0 0 0 3m0 3.75V16.5m12-3V3.75m0 9.75a1.5 
                                         1.5 0 0 1 0 3m0-3a1.5 1.5 0 0 0 0 3m0 3.75V16.5
                                         m-6-9V3.75m0 3.75a1.5 1.5 0 0 1 0 3m0-3a1.5 
                                         1.5 0 0 0 0 3m0 9.75V10.5" />
                            </svg>

                        </a>
                    @endif

                    {{-- PROFIL IKONICA --}}
                    <a href="{{ route('profile.show') }}"
                       title="Moj profil"
                       class="hover:text-blue-600">

                        <svg xmlns="http://www.w3.org/2000/svg" 
                            fill="none" 
                            viewBox="0 0 24 24" 
                            stroke-width="1.5" 
                            stroke="currentColor" 
                            class="size-6">
                            <path stroke-linecap="round" 
                            stroke-linejoin="round" 
                            d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488
                             7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963
                            0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0
                            0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>


                    </a>

                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                            Odjavi se
                        </button>
                    </form>

                @endguest

            </nav>

        </div>
    </header>

    {{-- SEARCH BAR --}}
    <div class="max-w-7xl mx-auto px-4 mb-4">
        @yield('search')
    </div>

    {{-- GLAVNA STRUKTURA --}}
    <main class="max-w-7xl mx-auto px-4">

        @if(View::hasSection('rightbar'))

            {{-- 3 kolone --}}
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

                {{-- LEVI SIDEBAR --}}
                <div class="lg:col-span-1">
                    @yield('sidebar')
                </div>

                {{-- CONTENT --}}
                <div class="lg:col-span-2">
                    @yield('content')
                </div>

                {{-- DESNI SIDEBAR --}}
                <div class="lg:col-span-1">
                    @yield('rightbar')
                </div>

            </div>

        @else

            {{-- Bez rightbara – full width content --}}
            <div class="flex gap-6">

                {{-- Sidebar --}}
                @yield('sidebar')

                {{-- Content --}}
                <div class="flex-1">
                    @yield('content')
                </div>

            </div>

        @endif

    </main>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    @yield('scripts')

</body>
</html>
