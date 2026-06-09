<h2>Data Matakuliah</h2>

<a href="{{ route('matakuliah.create') }}">+ Tambah Matakuliah</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Kode</th>
        <th>Nama</th>
        <th>SKS</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>
    @foreach($matakuliah as $mk)
    <tr>
        <td>{{ $mk->kode_mk }}</td>
        <td>{{ $mk->nama_mk }}</td>
        <td>{{ $mk->sks }}</td>
        <td>{{ $mk->jurusan->nama_jurusan ?? '-' }}</td>
        <td>
            <a href="{{ route('matakuliah.edit', $mk->id) }}">Edit</a>
            <form action="{{ route('matakuliah.destroy', $mk->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

<p><a href="/jurusan">Kembali ke Jurusan</a></p>
