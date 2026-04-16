<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Loomon — @yield('title', 'Dashboard')</title>

    <script src="https://cdn.tailwindcss.com"></script>

    @stack('styles')
</head>

<body class="bg-gray-100 text-gray-800">

{{-- ================= SIDEBAR ================= --}}
<div class="flex min-h-screen">

    <aside class="w-64 bg-white shadow-lg p-4">

        <h1 class="text-xl font-bold mb-6">🛒 Loomon POS</h1>

        <nav class="flex flex-col gap-2 text-sm">

            <a class="p-2 rounded hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-gray-200' : '' }}"
               href="{{ route('dashboard') }}">
                🏠 Dashboard
            </a>

            <a class="p-2 rounded hover:bg-gray-100 {{ request()->routeIs('sales.*') ? 'bg-gray-200' : '' }}"
               href="{{ route('sales.caisse') }}">
                🛒 Caisse
            </a>

            <a class="p-2 rounded hover:bg-gray-100 {{ request()->routeIs('products.*') ? 'bg-gray-200' : '' }}"
               href="{{ route('products.index') }}">
                📦 Produits
            </a>

            <a class="p-2 rounded hover:bg-gray-100 {{ request()->routeIs('stock.*') ? 'bg-gray-200' : '' }}"
               href="{{ route('stock.index') }}">
                📊 Stock
            </a>

            <a class="p-2 rounded hover:bg-gray-100 {{ request()->routeIs('credits.*') ? 'bg-gray-200' : '' }}"
               href="{{ route('credits.index') }}">
                💳 Crédits
            </a>

            <a class="p-2 rounded hover:bg-gray-100 {{ request()->routeIs('suppliers.*') ? 'bg-gray-200' : '' }}"
               href="{{ route('suppliers.index') }}">
                🚚 Fournisseurs
            </a>

            {{-- ❗ CORRECTION ICI --}}
            <a class="p-2 rounded hover:bg-gray-100 {{ request()->routeIs('reports.*') ? 'bg-gray-200' : '' }}"
               href="{{ route('reports.index') }}">
                📈 Rapports
            </a>

        </nav>

    </aside>

    {{-- ================= CONTENT ================= --}}
    <main class="flex-1 p-6">

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        {{-- PAGE CONTENT --}}
        @yield('content')

    </main>

</div>

@stack('scripts')

</body>
</html>