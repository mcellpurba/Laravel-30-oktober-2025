<!-- resources/views/mahasiswa/create.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Fakultas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="mb-3">Tambah Fakultas</h2>

    <form action="{{ url('/fakultas') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nama_fakultas" class="form-label">Nama Fakultas</label>
            <input type="text" name="nama_fakultas" id="nama_fakultas" class="form-control" value="{{ old('nama_fakultas') }}">
            @error('nama_fakultas') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="alamat_fakultas" class="form-label">Alamat</label>
            <input type="text" name="alamat_fakultas" id="alamat_fakultas" class="form-control" value="{{ old('alamat_fakultas') }}">
            @error('alamat_fakultas') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="no_telepon_fakultas" class="form-label">No Telepon</label>
            <input type="text" name="no_telepon_fakultas" id="no_telepon_fakultas" class="form-control" value="{{ old('no_telepon_fakultas') }}">
            @error('no_telepon_fakultas') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ url('/fakultas') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>