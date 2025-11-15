<!-- resources/views/mahasiswa/edit.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Edit Prodi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="mb-3">Edit Prodi</h2>

    <form action="{{ route('prodi.update', $prodi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="id_prodi" class="form-label">ID Prodi</label>
            <input type="text" name="id_prodi" id="id_prodi" class="form-control" value="{{ old('id_prodi', $prodi->id_prodi) }}">
            @error('id_prodi') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="nama_prodi" class="form-label">Nama Prodi</label>
            <input type="text" name="nama_prodi" id="nama_prodi" class="form-control" value="{{ old('nama_prodi', $prodi->nama_prodi) }}">
            @error('nama_prodi') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="alamat_prodi" class="form-label">Alamat Prodi</label>
            <input type="text" name="alamat_prodi" id="alamat_prodi" class="form-control" value="{{ old('alamat_prodi', $prodi->alamat_prodi) }}">
            @error('alamat_prodi') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-warning">Perbarui</button>
        <a href="{{ url('/prodi') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>


