<!DOCTYPE html>
<html>

<head>
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Tambah Siswa</h2>

        <a href="{{ route('students.index') }}" class="btn btn-secondary mb-3">Kembali</a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Input belum valid!</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}">
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <input type="text" name="address" class="form-control" value="{{ old('address') }}">
            </div>
            <div class="mb-3">
                <label>Tanggal lahir</label>
                <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}">
            </div>
            <div class="mb-3">
                <label>No hp ortu</label>
                <input type="text" name="parents_phone_number" class="form-control"
                    value="{{ old('parents_phone_number') }}">
            </div>
            <div class="mb-3">
                <label>Tanggal daftar</label>
                <input type="date" name="registration_date" class="form-control" value="{{ old('registration_date') }}">
            </div>
            <div class="mb-3">
                <label>Kelas</label>
                <input type="text" name="class" class="form-control" value="{{ old('class') }}">
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="active">Aktif</option>
                    <option value="inactive">Tidak Aktif</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</body>

</html>