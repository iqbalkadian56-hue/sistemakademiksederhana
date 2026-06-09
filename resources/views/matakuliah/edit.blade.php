<h2>Edit Matakuliah</h2>

<form action="{{ route('matakuliah.update', $matakuliah->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label>Kode MK</label>
        <input type="text" name="kode_mk" value="{{ $matakuliah->kode_mk }}" required>
    </div>
    <div>
        <label>Nama MK</label>
        <input type="text" name="nama_mk" value="{{ $matakuliah->nama_mk }}" required>
    </div>
    <div>
        <label>SKS</label>
        <input type="number" name="sks" value="{{ $matakuliah->sks }}" required>
    </div>
    <div>
        <label>Jurusan</label>
        <select name="id_jurusan">
            @foreach($jurusan as $j)
                <option value="{{ $j->id }}" {{ $matakuliah->id_jurusan == $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit">Update</button>
</form>

<p><a href="{{ route('matakuliah.index') }}">Kembali</a></p>
