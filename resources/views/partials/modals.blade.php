{{-- MODAL SISWA --}}
<div class="overlay" id="modalSiswa">
  <form class="modal" method="POST" action="{{ route('students.store') }}">
    @csrf
    <input type="hidden" name="_method" value="PUT" disabled>
    <input type="hidden" name="_form" value="siswa">
    <input type="hidden" name="_edit_id" value="{{ old('_edit_id') }}">
    <header><span class="mt">Form Tambah Siswa</span><span class="x" onclick="closeModal('modalSiswa')">✕</span></header>
    <div class="body">
      <label>NIS</label><input name="nis" value="{{ old('nis') }}" required>
      <label>Nama</label><input name="nama" value="{{ old('nama') }}" required>
      <label>Jenis Kelamin</label>
      <select name="jenis_kelamin" required>
        <option value="Laki-laki" @selected(old('jenis_kelamin') == 'Laki-laki')>Laki-laki</option>
        <option value="Perempuan" @selected(old('jenis_kelamin') == 'Perempuan')>Perempuan</option>
      </select>
      <label>Kelas</label><input name="kelas" value="{{ old('kelas') }}" placeholder="contoh: XI RPL 1" required>
    </div>
    <footer><button type="button" class="btn-g" onclick="closeModal('modalSiswa')">Batal</button>
      <button class="btn-p">Simpan</button></footer>
  </form>
</div>

{{-- MODAL OBAT --}}
<div class="overlay" id="modalObat">
  <form class="modal" method="POST" action="{{ route('medicines.store') }}">
    @csrf
    <input type="hidden" name="_method" value="PUT" disabled>
    <input type="hidden" name="_form" value="obat">
    <input type="hidden" name="_edit_id" value="{{ old('_edit_id') }}">
    <header><span class="mt">Form Tambah Obat</span><span class="x" onclick="closeModal('modalObat')">✕</span></header>
    <div class="body">
      <label>Nama Obat</label><input name="nama_obat" value="{{ old('nama_obat') }}" required>
      <label>Jenis</label>
      <select name="jenis" required>
        @foreach(['Tablet','Kapsul','Sirup','Salep','Cairan','Lainnya'] as $j)
          <option @selected(old('jenis') == $j)>{{ $j }}</option>
        @endforeach
      </select>
      <label>Stok</label><input type="number" min="0" name="stok" value="{{ old('stok') }}" required>
      <label>Satuan</label><input name="satuan" value="{{ old('satuan') }}" placeholder="strip / botol / pcs" required>
      <label>Tanggal Kedaluwarsa (Opsional)</label><input type="date" name="kedaluwarsa" value="{{ old('kedaluwarsa') }}">
    </div>
    <footer><button type="button" class="btn-g" onclick="closeModal('modalObat')">Batal</button>
      <button class="btn-p">Simpan</button></footer>
  </form>
</div>

{{-- MODAL KUNJUNGAN --}}
<div class="overlay" id="modalKunjungan">
  <form class="modal" method="POST" action="{{ route('visits.store') }}">
    @csrf
    <input type="hidden" name="_method" value="PUT" disabled>
    <input type="hidden" name="_form" value="kunjungan">
    <input type="hidden" name="_edit_id" value="{{ old('_edit_id') }}">
    <header><span class="mt">Form Kunjungan UKS</span><span class="x" onclick="closeModal('modalKunjungan')">✕</span></header>
    <div class="body">
      <label>Nama Siswa</label>
      <select name="student_id" required>
        @if($students->isEmpty())
          <option value="">(Tambahkan data siswa terlebih dahulu)</option>
        @else
          <option value="">-- Pilih siswa --</option>
          @foreach($students as $s)
            <option value="{{ $s->id }}" @selected(old('student_id') == $s->id)>{{ $s->nama }} ({{ $s->kelas }})</option>
          @endforeach
        @endif
      </select>
      <label>Tanggal &amp; Waktu</label>
      <input type="datetime-local" name="waktu" value="{{ old('waktu', now()->format('Y-m-d\TH:i')) }}" required>
      <label>Keluhan</label><input name="keluhan" value="{{ old('keluhan') }}" required>
      <label>Tindakan</label><input name="tindakan" value="{{ old('tindakan') }}" required>
      <label>Obat Diberikan (Opsional)</label><input name="obat" value="{{ old('obat') }}">
      <label>Jumlah Obat Diberikan</label><input type="number" min="0" name="jumlah_obat" value="{{ old('jumlah_obat') }}">
      <label>Status</label>
     <select name="status" required>
  <option value="Kembali ke Kelas">Kembali ke Kelas</option>
  <option value="Istirahat">Istirahat</option>
  <option value="Dirujuk">Dirujuk</option>
  <option value="Pulang">Pulang / Diantar ke Rumah</option>
</select>
    </div>
    <footer><button type="button" class="btn-g" onclick="closeModal('modalKunjungan')">Batal</button>
      <button class="btn-p">Simpan Kunjungan</button></footer>
  </form>
</div>