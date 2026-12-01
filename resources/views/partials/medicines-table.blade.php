<div class="tbl"><table>
  <thead><tr><th>No</th><th>Nama Obat</th><th>Jenis</th><th>Stok</th><th>Satuan</th><th>Kedaluwarsa</th><th>Aksi</th></tr></thead>
  <tbody>
  @forelse($medicines as $m)
    <tr>
      <td>{{ $loop->iteration }}</td><td>{{ $m->nama_obat }}</td><td>{{ $m->jenis }}</td>
      <td>{{ $m->stok }}</td><td>{{ $m->satuan }}</td>
      <td>{{ $m->kedaluwarsa ? \Carbon\Carbon::parse($m->kedaluwarsa)->format('d/m/Y') : '-' }}</td>
      <td class="act">
        <button class="btn-e"
          data-item="{{ json_encode([
              'id'          => $m->id,
              'nama_obat'   => $m->nama_obat,
              'jenis'       => $m->jenis,
              'stok'        => $m->stok,
              'satuan'      => $m->satuan,
              'kedaluwarsa' => $m->kedaluwarsa ? \Carbon\Carbon::parse($m->kedaluwarsa)->format('Y-m-d') : '',
          ]) }}"
          onclick="editItem(this,'modalObat')">Edit</button>
        <form method="POST" action="{{ route('medicines.destroy', $m) }}" onsubmit="return confirm('Hapus obat ini?')">
          @csrf @method('DELETE') <button class="btn-d">Hapus</button></form>
      </td>
    </tr>
  @empty
    <tr><td colspan="7" class="empty">Belum ada data obat.</td></tr>
  @endforelse
  </tbody>
</table></div>