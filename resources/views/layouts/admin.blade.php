<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title') | {{ App\Models\Parametre::get('site_titre', 'Riad') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-100 font-sans" x-data="{ sidebarOpen: true }">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'w-64' : 'w-16'"
            class="bg-amber-950 text-white transition-all duration-300 shrink-0">
            <div class="flex items-center gap-3 px-4 py-5 border-b border-amber-800">
                <span class="text-2xl">RH</span>
                <span x-show="sidebarOpen" class="font-bold text-lg">Riad Admin</span>
            </div>
            <nav class="flex-1 py-4 space-y-1 px-2">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition hover:bg-amber-800">
                    <span class="text-lg">DB</span>
                    <span x-show="sidebarOpen" class="text-sm">Dashboard</span>
                </a>
                <a href="{{ route('admin.chambres.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition hover:bg-amber-800">
                    <span class="text-lg">CH</span>
                    <span x-show="sidebarOpen" class="text-sm">Chambres</span>
                </a>
                <a href="{{ route('admin.saisons.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition hover:bg-amber-800">
                    <span class="text-lg">SA</span>
                    <span x-show="sidebarOpen" class="text-sm">Saisons</span>
                </a>
                <a href="{{ route('admin.tarifs.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition hover:bg-amber-800">
                    <span class="text-lg">TA</span>
                    <span x-show="sidebarOpen" class="text-sm">Tarifs</span>
                </a>
                <a href="{{ route('admin.reservations.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition hover:bg-amber-800">
                    <span class="text-lg">RE</span>
                    <span x-show="sidebarOpen" class="text-sm">Reservations</span>
                </a>
                <a href="{{ route('admin.parametres.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition hover:bg-amber-800">
                    <span class="text-lg">PA</span>
                    <span x-show="sidebarOpen" class="text-sm">Parametres</span>
                </a>
            </nav>
            <div class="px-2 pb-4">
                <a href="{{ route('home') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-amber-800 text-amber-300">
                    <span class="text-lg">VS</span>
                    <span x-show="sidebarOpen">Voir le site</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <header class="bg-white border-b px-6 py-3 flex justify-between items-center">
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-red-500 text-sm hover:text-red-700">Deconnexion</button>
                    </form>
                </div>
            </header>

            <!-- Flash messages -->
            <div class="px-6 pt-4">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Content -->
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>