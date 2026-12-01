@php
  $cell = function ($h, $p, $nilai) {
    $s = $h->status($p);
    if (!$s) return '-';
    return e($nilai).'<br><span class="badge lv'.$s[1].'">'.e($s[0]).'</span>';
  };
@endphp
<div class="tbl"><table>
  <thead><tr>
    <th>Tanggal</th><th>Siswa</th><th>Tinggi/Berat</th><th>IMT</th>
    <th>Tensi</th><th>Asam Urat</th><th>Hemoglobin</th><th>Gula Darah</th><th>Catatan</th><th>Aksi</th>
  </tr></thead>
  <tbody>
  @forelse($healthChecks as $h)
    <tr>
      <td>{{ $h->tanggal->format('d/m/Y') }}</td>
      <td>{{ $h->student->nama ?? '-' }}</td>
      <td>{{ $h->tinggi + 0 }} cm<br>{{ $h->berat + 0 }} kg</td>
      <td>{{ number_format($h->imt, 1, ',', '.') }}<br><span class="badge lv{{ $h->level }}">{{ $h->kategori }}</span></td>
      <td>{!! $cell($h,'tensi', $h->sistolik.'/'.$h->diastolik.' mmHg') !!}</td>
      <td>{!! $cell($h,'asam_urat', $h->asam_urat.' mg/dL') !!}</td>
      <td>{!! $cell($h,'hemoglobin', $h->hemoglobin.' g/dL') !!}</td>
      <td>{!! $cell($h,'gula', $h->gula_darah.' mg/dL ('.$h->jenis_gula.')') !!}</td>
      <td>{{ $h->catatan ?: '-' }}</td>
      <td><div class="act">
        <button type="button" class="btn-e" onclick="editItem(this,'modalHealth')"
          data-item="{{ json_encode($h->only(['id','student_id','tanggal','tinggi','berat','sistolik','diastolik','asam_urat','hemoglobin','gula_darah','jenis_gula','catatan'])) }}">Edit</button>
        <form method="POST" action="{{ url('health-checks/'.$h->id) }}" onsubmit="return confirm('Hapus data ini?')">
          @csrf @method('DELETE')<button class="btn-d">Hapus</button>
        </form>
      </div></td>
    </tr>
  @empty
    <tr><td colspan="10" class="empty">Belum ada data cek kesehatan.</td></tr>
  @endforelse
  </tbody>
</table></div>