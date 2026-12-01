@extends('layouts.app')

@section('content')
<div class="p-6 text-gray-100">
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-2xl font-bold flex items-center gap-2">
            <span>🧠</span> Edukasi Kesehatan Mental
        </h1>
        <p class="text-gray-400 text-sm mt-1">
            Panduan menjaga kesehatan mental, kuis cek suasana hati mandiri, dan akses bantuan konseling sekolah.
        </p>
    </div>

    {{-- Cek Suasana Hati Interaktif (Self Check-in) --}}
    <div class="bg-[#181920] border border-gray-800 rounded-xl p-6 mb-8">
        <h2 class="text-lg font-semibold mb-2">Bagaimana perasaanmu hari ini?</h2>
        <p class="text-sm text-gray-400 mb-4">Pilih kondisi yang paling menggambarkan keadaanmu saat ini untuk mendapatkan saran singkat:</p>
        
        <div class="flex flex-wrap gap-3 mb-4">
            <button type="button" onclick="showMoodAdvice('senang')" class="px-4 py-2 rounded-lg bg-[#232530] hover:bg-purple-600 transition text-sm font-medium">
                😊 Tenang & Bersemangat
            </button>
            <button type="button" onclick="showMoodAdvice('lelah')" class="px-4 py-2 rounded-lg bg-[#232530] hover:bg-purple-600 transition text-sm font-medium">
                😮‍💨 Lelah / Kurang Fokus
            </button>
            <button type="button" onclick="showMoodAdvice('cemas')" class="px-4 py-2 rounded-lg bg-[#232530] hover:bg-purple-600 transition text-sm font-medium">
                😟 Cemas / Tertekan
            </button>
            <button type="button" onclick="showMoodAdvice('sedih')" class="px-4 py-2 rounded-lg bg-[#232530] hover:bg-purple-600 transition text-sm font-medium">
                😢 Sedih / Butuh Teman Cerita
            </button>
        </div>

        <div id="mood-feedback" class="hidden p-4 rounded-lg bg-purple-950/40 border border-purple-700/50 text-sm text-purple-200"></div>
    </div>

    {{-- Daftar Artikel Edukasi --}}
    <h2 class="text-lg font-semibold mb-4">Materi & Panduan Praktis</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        @foreach($articles as $article)
        <div class="bg-[#181920] border border-gray-800 rounded-xl p-5 flex flex-col justify-between">
            <div>
                <span class="inline-block text-xs font-medium px-2.5 py-1 rounded-full bg-purple-600/20 text-purple-400 mb-3">
                    {{ $article['category'] }}
                </span>
                <h3 class="text-base font-bold text-white mb-2">{{ $article['title'] }}</h3>
                <p class="text-sm text-gray-400 mb-4">{{ $article['summary'] }}</p>
            </div>
            <div class="border-t border-gray-800 pt-3">
                <p class="text-xs font-semibold text-gray-300 mb-2">Langkah Praktis:</p>
                <ul class="text-xs text-gray-400 space-y-1.5 list-disc list-inside">
                    @foreach($article['tips'] as $tip)
                        <li>{{ $tip }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Kontak Layanan Konseling --}}
    <div class="bg-[#181920] border border-gray-800 rounded-xl p-6">
        <h2 class="text-lg font-semibold mb-1">🤝 Pusat Bantuan & Konseling</h2>
        <p class="text-sm text-gray-400 mb-4">Jangan ragu untuk berkonsultasi. Semua percakapan bersifat rahasia dan aman.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($contacts as $contact)
            <div class="p-4 rounded-lg bg-[#121318] border border-gray-800">
                <h4 class="font-semibold text-white text-sm">{{ $contact['name'] }}</h4>
                <p class="text-xs text-purple-400 mt-1">{{ $contact['schedule'] }}</p>
                <p class="text-xs text-gray-400 mt-1">Lokasi/Akses: {{ $contact['location'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    function showMoodAdvice(mood) {
        const box = document.getElementById('mood-feedback');
        const messages = {
            senang: "Senang mendengarnya! Pertahankan energi positif ini dengan tetap menjaga pola istirahat dan berbagi semangat ke teman sekitarmu.",
            lelah: "Tubuh dan pikiranmu memberi sinyal butuh jeda. Coba minum segelas air putih, lakukan peregangan 5 menit, dan jauhkan ponsel sejenak.",
            cemas: "Tarik napas perlahan selama 4 detik, tahan 7 detik, dan hembuskan perlahan selama 8 detik. Ulangi 3 kali. Kamu tidak harus menyelesaikan semuanya sekaligus.",
            sedih: "Perasaan sedih itu wajar dan valid. Jika terasa berat dipendam sendiri, petugas UKS atau Guru BK siap mendengarkan tanpa menghakimi."
        };
        box.textContent = messages[mood];
        box.classList.remove('hidden');
    }
</script>
@endsection