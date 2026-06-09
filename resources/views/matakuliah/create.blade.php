<h2>Tambah Matakuliah</h2>

<form action="{{ route('matakuliah.store') }}" method="POST">
    @csrf
    <div>
        <label>Kode MK</label>
        <input type="text" name="kode_mk" required>
    </div>
    <div>
        <label>Nama MK</label>
        <input type="text" name="nama_mk" required>
    </div>
    <div>
        <label>SKS</label>
        <input type="number" name="sks" required>
    </div>
    <div>
        <label>Jurusan</label>
        <select name="id_jurusan">
            @foreach($jurusan as $j)
                <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit">Simpan</button>
</form>

<p><a href="{{ route('matakuliah.index') }}">Kembali</a></p>
