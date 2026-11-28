<!DOCTYPE html>
<html><head>
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<div class="container mt-4">
<h4>Edit Mahasiswa</h4>
<form action="{{ route('mahasiswa.update', $mahasiswa->nim) }}" method="POST">
    @csrf @method('PUT')
    <div class="form-group"><label>NIM</label><input type="text" name="nim" value="{{ $mahasiswa->nim }}" class="form-control"></div>
    <div class="form-group"><label>Nama</label><input type="text" name="nama" value="{{ $mahasiswa->nama }}" class="form-control"></div>
    <div class="form-group"><label>Prodi</label>
        <select name="prodi" class="form-control">
            <option {{ $mahasiswa->prodi=='Teknik Informatika'?'selected':'' }}>Teknik Informatika</option>
            <option {{ $mahasiswa->prodi=='Teknik Mesin'?'selected':'' }}>Teknik Mesin</option>
            <option {{ $mahasiswa->prodi=='Teknik Industri'?'selected':'' }}>Teknik Industri</option>
            <option {{ $mahasiswa->prodi=='Sistem Informasi'?'selected':'' }}>Sistem Informasi</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
</form>
</div>
</body></html>