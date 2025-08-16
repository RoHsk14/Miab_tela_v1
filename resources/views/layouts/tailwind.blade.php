<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Miab Tela')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-gradient-to-br from-purple-600 to-indigo-500 text-white min-h-screen p-5 hidden md:block">
        <h2 class="text-2xl font-bold mb-6">Miab Tela</h2>
        <nav class="flex flex-col gap-2">
            <a href="{{ route('dashboard') }}" class="p-2 rounded hover:bg-indigo-700 {{ request()->routeIs('dashboard') ? 'bg-indigo-800' : '' }}">Dashboard</a>
            <a href="{{ route('clients.index') }}" class="p-2 rounded hover:bg-indigo-700 {{ request()->routeIs('clients.*') ? 'bg-indigo-800' : '' }}">Clients</a>
            <a href="{{ route('commandes.index') }}" class="p-2 rounded hover:bg-indigo-700 {{ request()->routeIs('commandes.*') ? 'bg-indigo-800' : '' }}">Commandes</a>
            <a href="{{ route('mesures.index') }}" class="p-2 rounded hover:bg-indigo-700 {{ request()->routeIs('mesures.*') ? 'bg-indigo-800' : '' }}">Mesures</a>
            <a href="{{ route('tailleurs.index') }}" class="p-2 rounded hover:bg-indigo-700 {{ request()->routeIs('tailleurs.*') ? 'bg-indigo-800' : '' }}">Tailleurs</a>
            <a href="{{ route('rappels.index') }}" class="p-2 rounded hover:bg-indigo-700 {{ request()->routeIs('rappels.*') ? 'bg-indigo-800' : '' }}">Rappels</a>
        </nav>
    </aside>

    <!-- Main content -->
    <main class="flex-1 p-6">
        @if(session('success'))
            <div class="bg-green-500 text-white p-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-500 text-white p-3 rounded mb-4">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
