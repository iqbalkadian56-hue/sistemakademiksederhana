<h2>Data Mahasiswa</h2>

<a href="{{ route('mahasiswa.create') }}">+ Tambah Mahasiswa</a>

&nbsp;&nbsp;
<a href="{{ route('mahasiswa.exportPdf') }}">Export PDF</a>
&nbsp;&nbsp;
<a href="{{ route('mahasiswa.exportExcel') }}">Export Excel</a>
&nbsp;&nbsp;
<a href="{{ route('mahasiswa.exportCsv') }}">Export CSV</a>

@if(session('success'))
    <div style="color:green">{{ session('success') }}</div>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>
    @foreach($mahasiswa as $m)
    <tr>
        <td>{{ $m->nim }}</td>
        <td>{{ $m->nama }}</td>
        <td>{{ $m->jurusan->nama_jurusan ?? '-' }}</td>
        <td>
            <a href="{{ route('mahasiswa.edit', $m->id) }}">Edit</a>
            <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

<p><a href="/jurusan">Kembali ke Jurusan</a></p>