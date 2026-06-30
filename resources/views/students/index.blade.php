<!DOCTYPE html>
<html>

<head>
    <title>CRUD Produk Laravel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>Data Produk</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">
            Tambah Produk
        </a>
        <table class="table table-bordered table-striped">
            <thead>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No hp ortu</th>
                <th>Kelas</th>
                <th>Status</th>
                <th width="220px">Aksi</th>
                </tr>
            </thead <tbody>
            @forelse($students as $student)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->address }}</td>
                    <td>{{ $student->parents_phone_number}}</td>
                    <td>{{ $student->class}}</td>
                    <td>{{ $student->status}}</td>
                    <td>
                        <a href="{{ route('students.show', $student->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Data belum tersedia</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        {{ $students->links() }}
    </div>
</body>

</html>