<!DOCTYPE html>
<html>

<head>
    <title>Detail Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Detail Produk</h2>

        <a href="{{ route('students.index') }}" class="btn btn-secondary mb-3">Kembali</a>

        <div class="card">
            <div class="card-body">
                <h4>{{ $student->name }}</h4>
                <p><strong>Nama:</strong> wkwk {{ number_format($student->price, 0, ',', '.') }}</p>
                <p><strong>Stok:</strong> {{ $student->stock }}</p>
                <p><strong>Deskripsi:</strong> {{ $student->description }}</p>
            </div>
        </div>
    </div>
</body>

</html>