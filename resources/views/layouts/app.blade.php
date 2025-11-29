<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD Mahasiswa</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

    <nav class="bg-blue-600 p-4 text-white">
        <div class="max-w-7xl mx-auto flex justify-between">
            <h1 class="font-bold">SIAKAD AMIK - Mahasiswa</h1>
            <div>
                <a href="{{ route('logout') }}"
                   class="hover:underline"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                   Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </div>
    </nav>

    <div class="flex">
        <aside class="w-64 bg-white shadow-md min-h-screen">
            <ul class="p-4 space-y-2">
                <li><a href="{{ route('mahasiswa.dashboard') }}" class="block p-2 hover:bg-blue-100 rounded">Dashboard</a></li>
                <li><a href="{{ route('mahasiswa.krs') }}" class="block p-2 hover:bg-blue-100 rounded">KRS</a></li>
                <li><a href="{{ route('mahasiswa.jadwal') }}" class="block p-2 hover:bg-blue-100 rounded">Jadwal Kuliah</a></li>
                <li><a href="{{ route('mahasiswa.nilai') }}" class="block p-2 hover:bg-blue-100 rounded">Nilai</a></li>
                <li><a href="{{ route('mahasiswa.presensi') }}" class="block p-2 hover:bg-blue-100 rounded">Presensi</a></li>
            </ul>
        </aside>

        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

</body>
</html>
