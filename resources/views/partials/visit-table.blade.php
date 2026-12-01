<div class="tbl"><table>
  <thead><tr>
    <th>No</th><th>Waktu</th><th>Siswa (Kelas)</th><th>Keluhan</th><th>Tindakan</th>
    <th>Obat Diberikan</th><th>Status</th><th>Aksi (CRUD)</th>
  </tr></thead>
  <tbody>
  @forelse($visits as $v)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $v->waktu->format('d/m/Y H:i') }}</td>
      <td>{{ $v->student?->nama }} ({{ $v->student?->kelas }})</td>
      <td>{{ $v->keluhan }}</td>
      <td>{{ $v->tindakan }}</td>
      <td>{{ $v->obat ?: '-' }}@if($v->jumlah_obat) ({{ $v->jumlah_obat }})@endif</td>
      <td>{{ $v->status }}</td>
      <td class="act">
        <button class="btn-e" data-item="{{ json_encode($v->only(['id','student_id','keluhan','tindakan','obat','jumlah_obat','status']) + ['waktu' => $v->waktu->format('Y-m-d\TH:i')]) }}" onclick="editItem(this,'modalKunjungan')">Edit</button>
        <form method="POST" action="{{ route('visits.destroy', $v) }}" onsubmit="return confirm('Hapus catatan ini?')">
          @csrf @method('DELETE') <button class="btn-d">Hapus</button></form>
      </td>
    </tr>
  @empty
    <tr><td colspan="8" class="empty">Belum ada catatan keseluruhan data kunjungan.</td></tr>
  @endforelse
  </tbody>
</table></div>