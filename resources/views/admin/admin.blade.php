<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin – @yield('title') | Riad Dar Zitoun</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important
        }
    </style>
    @stack('styles')
</head>

<body class="bg-gray-100 font-sans" x-data="{ sidebarOpen: true }">

    <div class="flex min-h-screen">

        {{-- ════════════════════ SIDEBAR ════════════════════ --}}
        <aside :class="sidebarOpen ? 'w-64' : 'w-16'"
            class="bg-amber-950 text-white flex flex-col transition-all duration-300 shrink-0">

            {{-- Logo --}}
            <div class="flex items-center gap-3 px-4 py-5 border-b border-amber-800">
                <span class="text-2xl"></span>
                <span x-show="sidebarOpen" class="font-bold text-lg">Riad Admin</span>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 py-4 space-y-1 px-2">
                @php
                    $links = [
                        ['route' => 'admin.dashboard', 'icon' => '', 'label' => 'Tableau de bord'],
                        ['route' => 'admin.chambres.index', 'icon' => '', 'label' => 'Chambres'],
                        ['route' => 'admin.saisons.index', 'icon' => '', 'label' => 'Saisons'],
                        ['route' => 'admin.tarifs.index', 'icon' => '', 'label' => 'Tarifs'],
                        ['route' => 'admin.reservations.index', 'icon' => '', 'label' => 'Réservations'],
                    ];
                @endphp

                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition
                          {{ request()->routeIs($link['route']) ? 'bg-amber-700 text-white' : 'hover:bg-amber-800 text-amber-200' }}">
                        <span class="text-lg shrink-0">{{ $link['icon'] }}</span>
                        <span x-show="sidebarOpen" class="text-sm font-medium">{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- Retour au site --}}
            <div class="px-2 pb-4">
                <a href="{{ route('home') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-amber-800 text-amber-300 text-sm transition">
                    <span></span>
                    <span x-show="sidebarOpen">Voir le site</span>
                </a>
            </div>
        </aside>

        {{-- ════════════════════ CONTENU PRINCIPAL ════════════════════ --}}
        <div class="flex-1 flex flex-col overflow-hidden">

            {{-- Topbar --}}
            <header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-lg font-semibold text-gray-800">@yield('title')</h1>
                </div>

                <div class="flex items-center gap-4 text-sm text-gray-600">
                    <span> {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-red-500 hover:text-red-700 transition">Déconnexion</button>
                    </form>
                </div>
            </header>

            {{-- Flash messages --}}
            <div class="px-6 pt-4">
                @if (session('success'))
                    <div class="bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg mb-4 flex justify-between"
                        x-data x-init="setTimeout(() => $el.remove(), 4000)">
                        <span> {{ session('success') }}</span>
                        <button @click="$el.remove()" class="font-bold text-green-600">×</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg mb-4">
                        <p class="font-medium mb-1">Erreurs :</p>
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Page content --}}
            <main class="flex-1 overflow-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
