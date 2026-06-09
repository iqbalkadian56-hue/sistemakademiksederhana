<h2>Tambah Jurusan</h2>

<form method="POST" action="/jurusan">
    @csrf

    <label>Nama Jurusan</label><br>
    <input type="text" name="nama_jurusan" required>

    <br><br>

    <button type="submit">Simpan</button>
</form>

<br>
<a href="/jurusan">Kembali</a>
<form action="{{ route('mahasiswa.store') }}" method="POST">
@csrf

<input type="text" name="nama" placeholder="Nama">
<input type="text" name="nim" placeholder="NIM">

<select name="jurusan_id">
    @foreach($jurusan as $j)
        <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
    @endforeach
</select>

<button>Simpan</button>
</form>
<form action="{{ route('matakuliah.store') }}" method="POST">
@csrf

<input type="text" name="kode_mk" placeholder="Kode MK">
<input type="text" name="nama_mk" placeholder="Nama MK">
<input type="number" name="sks" placeholder="SKS">

<select name="jurusan_id">
    @foreach($jurusan as $j)
        <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
    @endforeach
</select>

<button>Simpan</button>
</form>