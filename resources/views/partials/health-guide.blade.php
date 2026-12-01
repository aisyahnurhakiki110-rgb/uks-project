<div class="card" style="margin-top:20px">
  <div class="head"><div>
    <h3>📖 Panduan Penyakit &amp; Solusi</h3>
    <p>Penjelasan setiap kategori hasil pemeriksaan beserta cara penanganannya.</p>
  </div></div>

  <div class="note">
    Informasi ini bersifat edukasi dan untuk skrining awal, bukan pengganti diagnosis dokter.
    Batas nilai memakai acuan dewasa; untuk siswa di bawah 18 tahun, penilaian IMT dan tensi
    yang tepat memakai standar menurut umur sehingga hasil perlu dikonfirmasi tenaga kesehatan.
  </div>

  @foreach(\App\Services\HealthAssessor::KB as $aspek)
    <details class="guide">
      <summary>{{ $aspek['judul'] }}</summary>
      <p class="rng">Rentang acuan: {{ $aspek['rentang'] }}</p>
      @foreach($aspek['kategori'] as $nama => $info)
        <div class="gitem">
          <span class="badge lv{{ $info['level'] }}">{{ $nama }}</span>
          <p>{{ $info['penjelasan'] }}</p>
          <ul>
            @foreach($info['solusi'] as $s)<li>{{ $s }}</li>@endforeach
          </ul>
        </div>
      @endforeach
    </details>
  @endforeach
</div>