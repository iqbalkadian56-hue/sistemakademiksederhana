<h2>Tambah Mahasiswa</h2>

<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf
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
        <input type="text" name="nim" required>
    </div>
    <div>
        <label>Nama</label>
        <input type="text" name="nama" required>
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

<p><a href="/">Kembali</a></p>
