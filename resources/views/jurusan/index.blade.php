<h2>Data Jurusan</h2>

<a href="/jurusan/create">+ Tambah Jurusan</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama Jurusan</th>
        <th>Aksi</th>
    </tr>

    @foreach($jurusan as $j)
    <tr>
        <td>{{ $j->nama_jurusan }}</td>
        <td>
            <a href="/jurusan/edit/{{ $j->id }}">Edit</a>

            <form action="/jurusan/{{ $j->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

<p>
  <a href="{{ route('mahasiswa.index') }}">Lihat Data Mahasiswa</a> | 
  <a href="{{ route('matakuliah.index') }}">Lihat Data Matakuliah</a>
</p>