<h2>Edit Mahasiswa</h2>

<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
    @csrf
    @method('PUT')
    @if($errors->any())
        <div style="color:red">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div>
        <label>NIM</label>
        <input type="text" name="nim" value="{{ $mahasiswa->nim }}" required>
    </div>
    <div>
        <label>Nama</label>
        <input type="text" name="nama" value="{{ $mahasiswa->nama }}" required>
    </div>
    <div>
        <label>Jurusan</label>
        <select name="id_jurusan">
            @foreach($jurusan as $j)
                <option value="{{ $j->id }}" {{ $mahasiswa->id_jurusan == $j->id ? 'selected' : '' }}>{{ $j->nama_jurusan }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit">Update</button>
</form>

<p><a href="{{ route('mahasiswa.index') }}">Kembali</a></p>
