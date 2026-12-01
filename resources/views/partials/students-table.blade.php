<div class="tbl"><table>
  <thead><tr><th>No</th><th>NIS</th><th>Nama</th><th>Jenis Kelamin</th><th>Kelas</th><th>Aksi</th></tr></thead>
  <tbody>
  @forelse($students as $s)
    <tr>
      <td>{{ $loop->iteration }}</td><td>{{ $s->nis }}</td><td>{{ $s->nama }}</td>
      <td>{{ $s->jenis_kelamin }}</td><td>{{ $s->kelas }}</td>
      <td class="act">
        <button class="btn-e" data-item="{{ json_encode($s->only(['id','nis','nama','jenis_kelamin','kelas'])) }}" onclick="editItem(this,'modalSiswa')">Edit</button>
        <form method="POST" action="{{ route('students.destroy', $s) }}" onsubmit="return confirm('Hapus siswa ini? Kunjungannya ikut terhapus.')">
          @csrf @method('DELETE') <button class="btn-d">Hapus</button></form>
      </td>
    </tr>
  @empty
    <tr><td colspan="6" class="empty">Belum ada data siswa.</td></tr>
  @endforelse
  </tbody>
</table></div>