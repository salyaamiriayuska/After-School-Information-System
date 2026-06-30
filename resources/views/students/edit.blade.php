<!DOCTYPE html>
<html>

<head>
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Edit Produk</h2>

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

        <form action="{{ route('students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $student->name) }}">
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <input type="text" name="address" class="form-control" value="{{ old('price', $student->address) }}">
            </div>
            <div class="mb-3">
                <label>Tanggal lahir</label>
                <input type="date" name="birth_date" class="form-control"
                    value="{{ old('price', $student->birth_date) }}">
                <div class="mb-3">
                    <label>No hp ortu</label>
                    <input type="text" name="parents_phone_number" class="form-control"
                        value="{{ old('price', $student->parents_phone_number) }}">
                    <div class="mb-3">
                        <label>Tanggal registrasi</label>
                        <input type="date" name="registration_date" class="form-control"
                            value="{{ old('price', $student->registration_date) }}">
                        <div class="mb-3">
                            <label>Kelas</label>
                            <input type="text" name="class" class="form-control"
                                value="{{ old('price', $student->class) }}">
                        </div>
                        <div class="mb-3">
                            <label>Status</label>
                            <input type="text" name="status" class="form-control"
                                value="{{ old('price', $student->status) }}">
                        </div>
                        <div class="mb-3">

                            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</body>

</html>