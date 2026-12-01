<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UKS Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-100 font-sans leading-normal tracking-normal flex h-screen overflow-hidden">

    <aside class="w-64 bg-gray-950 border-r border-gray-800 flex flex-col justify-between p-4">
        <div>
            <div class="flex items-center space-x-2 mb-8 px-2">
                <span class="text-2xl">🏥</span>
                <span class="text-xl font-bold text-purple-400">UKS Sekolah</span>
            </div>
            
            <nav class="space-y-2">
                <a href="http://127.0.0.1:8000/" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-300 hover:bg-gray-800 transition">
                    <span>🏠</span>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-300 hover:bg-gray-800 transition">
                    <span>👨‍🎓</span>
                    <span>Data Siswa</span>
                </a>
                <a href="{{ route('medicines.index') }}" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg bg-purple-600 text-white font-medium transition">
                    <span>💊</span>
                    <span>Manajemen Obat</span>
                </a>
                <a href="{{ route('mental-health.index') }}" 
                class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('mental-health.*') ? 'bg-purple-600 text-white' : 'text-gray-300 hover:bg-gray-800' }}">
                 <span>🧠</span>
                 <span>Kesehatan Mental</span>
                </a>
            </nav>
        </div>

        <div class="px-2">
            <a href="#" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg text-red-400 hover:bg-gray-800 transition">
                <span>🚪</span>
                <span>Keluar</span>
            </a>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-8">
        @yield('content')
    </main>

</body>
</html>