<h2>Edit Jurusan</h2>

<form method="POST" action="/jurusan/{{ $jurusan->id_jurusan }}">
    @csrf
    @method('PUT')

    <label>Nama Jurusan</label><br>
    <input type="text" name="nama_jurusan" value="{{ $jurusan->nama_jurusan }}" required>

    <br><br>

    <button type="submit">Update</button>
</form>

<br>
<a href="/jurusan">Kembali</a>
<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nama" value="{{ $mahasiswa->nama }}">
<input type="text" name="nim" value="{{ $mahasiswa->nim }}">

<select name="jurusan_id">
    @foreach($jurusan as $j)
        <option value="{{ $j->id }}"
            {{ $mahasiswa->jurusan_id == $j->id ? 'selected' : '' }}>
            {{ $j->nama_jurusan }}
        </option>
    @endforeach
</select>

<button>Update</button>
</form>
<form action="{{ route('matakuliah.update', $matakuliah->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="kode_mk" value="{{ $matakuliah->kode_mk }}">
<input type="text" name="nama_mk" value="{{ $matakuliah->nama_mk }}">
<input type="number" name="sks" value="{{ $matakuliah->sks }}">

<select name="jurusan_id">
    @foreach($jurusan as $j)
        <option value="{{ $j->id }}"
            {{ $matakuliah->jurusan_id == $j->id ? 'selected' : '' }}>
            {{ $j->nama_jurusan }}
        </option>
    @endforeach
</select>

<button>Update</button>
</form>