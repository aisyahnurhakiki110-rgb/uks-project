<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard - Sistem Manajemen UKS</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;font-family:system-ui,Segoe UI,Arial,sans-serif;background:#0f0f12;color:#fff;display:flex;min-height:100vh}
  aside{width:195px;border-right:1px solid #2a2a30;padding:24px 10px;display:flex;flex-direction:column;flex-shrink:0}
  aside h2{font-size:16px;color:#c4b5fd;margin:0 0 28px 8px}
  aside a{display:block;padding:10px 12px;margin-bottom:6px;border-radius:8px;color:#fff;text-decoration:none;font-size:12px;cursor:pointer}
  aside a.active{background:#7c3aed}
  aside .out{margin-top:auto;color:#f87171;font-weight:700}
  main{flex:1;padding:36px 30px;min-width:0}
  h1{margin:0 0 6px;font-size:24px} .sub{font-size:13px;margin:0 0 28px}
  .cards{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:34px}
  .card{background:#18181c;border:1px solid #2a2a30;border-radius:12px;padding:20px}
  .card b{display:block;font-size:13px;margin-bottom:10px}
  .card .n{font-size:22px;font-weight:700;margin-bottom:12px}
  .btn-o{background:none;color:#fff;border:1px solid #fff;border-radius:4px;padding:4px 8px;font-size:11px;cursor:pointer}
  .btn-p{background:#7c3aed;color:#fff;border:0;border-radius:8px;padding:10px 16px;font-weight:700;font-size:13px;cursor:pointer}
  .btn-g{background:#6b7280;color:#fff;border:0;border-radius:6px;padding:8px 12px;font-weight:700;cursor:pointer}
  .btn-d{background:#dc2626;color:#fff;border:0;border-radius:6px;padding:5px 10px;font-size:11px;cursor:pointer}
  .btn-e{background:#2563eb;color:#fff;border:0;border-radius:6px;padding:5px 10px;font-size:11px;cursor:pointer}
  .act{display:flex;gap:6px} .act form{margin:0}
  .head{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px;gap:12px}
  .head h3{margin:0 0 4px;font-size:18px} .head p{margin:0;font-size:12px}
  table{width:100%;border-collapse:collapse;font-size:12px}
  th{color:#a78bfa;text-align:left;padding:14px 12px;background:#1d1d22}
  td{padding:12px;border-top:1px solid #2a2a30;vertical-align:top}
  .tbl{border:1px solid #2a2a30;border-radius:10px;overflow-x:auto}
  .empty{text-align:center;padding:26px}
  .tab{display:none} .tab.show{display:block}
  .flash{background:#052e16;border:1px solid #16a34a;color:#4ade80;padding:10px 14px;border-radius:8px;margin-bottom:16px;font-size:13px}
  .err{background:#450a0a;border:1px solid #dc2626;color:#fca5a5;padding:10px 14px;border-radius:8px;margin-bottom:16px;font-size:13px}
  .overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.65);align-items:center;justify-content:center;z-index:10;overflow:auto;padding:20px}
  .overlay.open{display:flex}
  .modal{background:#18181c;border:1px solid #2a2a30;border-radius:8px;width:100%;max-width:375px}
  .modal header{display:flex;justify-content:space-between;padding:14px 12px;border-bottom:1px solid #2a2a30;font-weight:700}
  .modal header .x{cursor:pointer;color:#aaa}
  .modal .body{padding:12px}
  .modal label{display:block;font-size:12px;font-weight:600;margin:10px 0 6px}
  .modal input:not([type=hidden]),.modal select{width:100%;padding:8px 10px;border-radius:5px;border:1px solid #3a3a42;background:#e8f0fe;color:#111;font-size:12px}
  .modal footer{display:flex;justify-content:flex-end;gap:8px;padding:12px;border-top:1px solid #2a2a30}
    .btn-i{background:#0d9488;color:#fff;border:0;border-radius:6px;padding:5px 10px;font-size:11px;cursor:pointer}
  .badge{display:inline-block;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:700}
  .lv0{background:#052e16;color:#4ade80} .lv1{background:#422006;color:#fbbf24}
  .lv2{background:#431407;color:#fb923c} .lv3{background:#450a0a;color:#f87171}
  .row2{display:grid;grid-template-columns:1fr 1fr;gap:10px}
  .prev{font-size:12px;color:#c4b5fd;margin:8px 0 0}
  .hint{font-size:11px;color:#9ca3af;margin:10px 0 0}
  .note{background:#1d1d22;border:1px solid #2a2a30;border-radius:8px;padding:10px 12px;font-size:12px;margin-bottom:14px;color:#d1d5db}
  details.guide{border:1px solid #2a2a30;border-radius:8px;margin-bottom:10px;padding:10px 14px}
  details.guide summary{cursor:pointer;font-weight:700;font-size:14px}
  .rng{font-size:11px;color:#a78bfa;margin:10px 0}
  .gitem{background:#1d1d22;border-radius:8px;padding:12px;margin-top:10px;font-size:12px}
  .gitem p{margin:8px 0} .gitem ul{margin:6px 0 0;padding-left:18px} .gitem li{margin-bottom:4px}
  .dtop{display:flex;justify-content:space-between;align-items:center;gap:8px}
  .dsum p{font-size:12px;margin:10px 0 0} .sub{font-size:12px;display:block}
  td small{color:#9ca3af}
  /* --- tambahan: Visi Misi & Edukasi Mental --- */
  .mh-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px}
  .mh-grid .gitem{margin-top:0}
  .mh-title{color:#c4b5fd;font-size:14px;font-weight:700;margin:0 0 6px}
  @media(max-width:800px){.mh-grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<aside>
  <h2>🏥 UKS Sekolah</h2>
  <a data-tab="dashboard" class="active">🏠 Dashboard</a>
  <a data-tab="siswa">👥 Data Siswa</a>
  <a data-tab="obat">💊 Manajemen Obat</a>
  <a data-tab="kunjungan">📋 Kunjungan &amp; Sakit</a>
  <a data-tab="kesehatan">📊 Cek Kesehatan &amp; IMT</a>
  <a data-tab="visimisi">🎯 Visi &amp; Misi UKS</a>
  <a data-tab="mental">🧠 Edukasi Kesehatan Mental</a>
  <form method="POST" action="{{ route('logout') }}" style="margin-top:auto">
    @csrf
    <a class="out" style="margin:0" href="#" onclick="event.preventDefault();this.closest('form').submit()">🚪 keluar</a>
</form>
  </aside>

<main>
  @if(session('success')) <div class="flash">{{ session('success') }}</div> @endif
  @if($errors->any())
    <div class="err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
  @endif

  <section id="tab-dashboard" class="tab show">
    <h1>Halo, Petugas UKS! 👋</h1>
    <p class="sub">Selamat datang kembali di panel administrasi kesehatan sekolah.</p>
    <div class="cards">
      <div class="card"><b>Total Siswa Terdaftar</b><div class="n">{{ $totalSiswa }}</div>
        <button class="btn-o" data-tab="siswa">Kelola Siswa →</button></div>
      <div class="card"><b>Total Stok Obat</b><div class="n">{{ $totalObat }}</div>
        <button class="btn-o" data-tab="obat">Kelola Obat →</button></div>
      <div class="card"><b>Total Kunjungan Sakit</b><div class="n">{{ $totalKunjungan }}</div>
        <button class="btn-o" data-tab="kunjungan">Lihat Rekam Medis →</button></div>
    </div>
    <div class="card">
      <div class="head">
        <div><h3>📋 Keseluruhan Data Rekam Medis &amp; Kunjungan</h3>
          <p>Ringkasan seluruh aktivitas dan kunjungan kesehatan siswa di UKS.</p></div>
        <button class="btn-p" onclick="openForm('modalKunjungan')">+ Catat Kunjungan Baru</button>
      </div>
      @include('partials.visit-table')
    </div>
  </section>

  <section id="tab-siswa" class="tab">
    <div class="card">
      <div class="head">
        <div><h3>👥 Data Siswa</h3><p>Daftar siswa yang terdaftar di UKS.</p></div>
        <button class="btn-p" onclick="openForm('modalSiswa')">+ Tambah Siswa</button>
      </div>
      @include('partials.students-table')
    </div>
  </section>

  <section id="tab-obat" class="tab">
    <div class="card">
      <div class="head">
        <div><h3>💊 Manajemen Obat</h3><p>Daftar obat dan stok yang tersedia di UKS.</p></div>
        <button class="btn-p" onclick="openForm('modalObat')">+ Tambah Obat</button>
      </div>
      @include('partials.medicines-table')
    </div>
  </section>

  <section id="tab-kunjungan" class="tab">
    <div class="card">
      <div class="head">
        <div><h3>📋 Kunjungan &amp; Sakit</h3><p>Seluruh catatan kunjungan siswa ke UKS.</p></div>
        <button class="btn-p" onclick="openForm('modalKunjungan')">+ Catat Kunjungan Baru</button>
      </div>
      @include('partials.visit-table')
    </div>
  </section>

  <section id="tab-kesehatan" class="tab">
  <div class="card">
    <div class="head">
      <div><h3>📊 Cek Kesehatan &amp; IMT</h3><p>Pengukuran tinggi, berat, dan Indeks Massa Tubuh siswa.</p></div>
      <button class="btn-p" onclick="openForm('modalHealth')">+ Tambah Pengukuran</button>
    </div>
    @include('partials.health-table')
  </div>
</section>

  {{-- ===== TAMBAHAN: Visi & Misi UKS ===== --}}
  <section id="tab-visimisi" class="tab">
    <div class="card">
      <div class="head">
        <div><h3>🎯 Visi &amp; Misi UKS 43 Jakarta</h3><p>Arah dan tujuan Usaha Kesehatan Sekolah.</p></div>
      </div>
      <div class="mh-grid">
        <div class="gitem">
          <div class="mh-title">Visi</div>
          <p>Terwujudnya warga sekolah yang sehat jasmani, rohani, dan sosial, serta hidup dalam lingkungan sekolah yang bersih, aman, dan nyaman.</p>
        </div>
        <div class="gitem">
          <div class="mh-title">Misi</div>
          <ul>
            <li>Menyelenggarakan pelayanan kesehatan dasar dan pertolongan pertama bagi warga sekolah.</li>
            <li>Menanamkan perilaku hidup bersih dan sehat (PHBS).</li>
            <li>Memberikan pendidikan kesehatan, termasuk kesehatan mental dan gizi seimbang.</li>
            <li>Memantau status gizi dan kesehatan siswa secara berkala.</li>
            <li>Menciptakan lingkungan sekolah yang sehat dan bebas dari perundungan.</li>
          </ul>
        </div>
      </div>
      <div class="note">Catatan: teks ini contoh umum. Silakan sesuaikan dengan visi &amp; misi resmi UKS 43 Jakarta.</div>
    </div>
  </section>

  {{-- ===== TAMBAHAN: Edukasi Kesehatan Mental ===== --}}
  <section id="tab-mental" class="tab">
    <div class="card">
      <div class="head">
        <div><h3>🧠 Edukasi Kesehatan Mental</h3><p>Kesehatan mental sama pentingnya dengan kesehatan fisik.</p></div>
      </div>

      <div class="mh-grid">
        <div class="gitem">
          <div class="mh-title">Apa itu kesehatan mental?</div>
          <p>Kondisi ketika seseorang mampu mengelola emosi, berpikir jernih, belajar, bergaul, dan menghadapi tekanan sehari-hari. Merasa sedih atau cemas sesekali itu wajar.</p>
        </div>
        <div class="gitem">
          <div class="mh-title">Tanda yang perlu diperhatikan</div>
          <ul>
            <li>Sedih, murung, atau mudah marah berkepanjangan</li>
            <li>Sulit tidur atau tidur terlalu banyak</li>
            <li>Menarik diri dari teman dan kegiatan</li>
            <li>Sulit konsentrasi, prestasi menurun</li>
            <li>Sering sakit kepala/perut tanpa sebab jelas</li>
          </ul>
        </div>
        <div class="gitem">
          <div class="mh-title">Mengelola stres</div>
          <ul>
            <li>Tarik napas dalam (4 detik tarik, 6 detik buang)</li>
            <li>Tidur cukup 8–10 jam dan olahraga ringan</li>
            <li>Atur waktu belajar dan istirahat</li>
            <li>Batasi waktu media sosial</li>
            <li>Tulis perasaan di jurnal</li>
          </ul>
        </div>
        <div class="gitem">
          <div class="mh-title">Cegah perundungan (bullying)</div>
          <ul>
            <li>Jangan menertawakan atau mengejek teman</li>
            <li>Laporkan ke guru/BK bila melihat atau mengalaminya</li>
            <li>Rangkul teman yang sedang dikucilkan</li>
          </ul>
        </div>
        <div class="gitem">
          <div class="mh-title">Cara membantu teman</div>
          <ul>
            <li>Dengarkan tanpa menghakimi</li>
            <li>Ajak bicara dengan guru BK atau petugas UKS</li>
            <li>Jangan menyebarkan ceritanya</li>
          </ul>
        </div>
        <div class="gitem">
          <div class="mh-title">Kapan harus mencari bantuan?</div>
          <p>Jika perasaan berat berlangsung lebih dari 2 minggu atau mengganggu kegiatan, bicaralah dengan guru BK, orang tua, atau tenaga profesional (psikolog/psikiater, puskesmas).</p>
        </div>
      </div>

      <div class="note">⚠️ <b>Darurat:</b> jika ada yang berpikir menyakiti diri sendiri, jangan dibiarkan sendiri, segera hubungi orang dewasa tepercaya atau layanan darurat setempat. Layanan konseling Kemenkes: <b>119 ext. 8</b>.</div>
    </div>
  </section>
</main>

@include('partials.modals')
@include('partials.health-modals')
<script>
  const CFG = {
    modalSiswa:     { base:'{{ url('students') }}',  add:'Form Tambah Siswa',   edit:'Form Edit Siswa' },
    modalObat:      { base:'{{ url('medicines') }}', add:'Form Tambah Obat',    edit:'Form Edit Obat' },
    modalKunjungan: { base:'{{ url('visits') }}',    add:'Form Kunjungan UKS',  edit:'Form Edit Kunjungan' },
    modalHealth: { base:'{{ url('health-checks') }}', add:'Form Cek Kesehatan', edit:'Form Edit Cek Kesehatan' },
  };

  function showTab(name){
    document.querySelectorAll('.tab').forEach(t => t.classList.toggle('show', t.id === 'tab-' + name));
    document.querySelectorAll('aside a[data-tab]').forEach(a => a.classList.toggle('active', a.dataset.tab === name));
  }
  document.querySelectorAll('[data-tab]').forEach(el => el.addEventListener('click', () => {
    location.hash = el.dataset.tab; showTab(el.dataset.tab);
  }));

  // item = null -> mode tambah; item = {id, ...} -> mode edit
  function openForm(id, item){
    const c = CFG[id], m = document.getElementById(id), f = m.querySelector('form');
    const meth = f.querySelector('input[name=_method]'), eid = f.querySelector('input[name=_edit_id]');
    if (item) {
      f.action = c.base + '/' + item.id; meth.disabled = false; eid.value = item.id;
      Object.keys(item).forEach(k => { if (f.elements[k] && k !== 'id') f.elements[k].value = item[k] ?? ''; });
      m.querySelector('.mt').textContent = c.edit;
    } else {
      f.reset(); f.action = c.base; meth.disabled = true; eid.value = '';
      m.querySelector('.mt').textContent = c.add;
    }
    m.classList.add('open');
  }
  function editItem(btn, id){ openForm(id, JSON.parse(btn.dataset.item)); }
  function closeModal(id){ document.getElementById(id).classList.remove('open'); }

  showTab((location.hash || '#dashboard').slice(1));

  @if($errors->any() && old('_form'))
    openForm('{{ ['siswa'=>'modalSiswa','obat'=>'modalObat','kunjungan'=>'modalKunjungan'][old('_form')] ?? 'modalSiswa' }}',
             @if(old('_edit_id')) { id: {{ (int) old('_edit_id') }} } @else null @endif);
  @endif
</script>
</body>
</html>