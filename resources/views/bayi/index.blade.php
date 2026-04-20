<!DOCTYPE html>
<html>
<head>
    <title>Data Bayi Posyandu</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="mb-4 text-center">Data Bayi Posyandu</h2>

    <a href="/bayi/create" class="btn btn-primary mb-3">+ Tambah Data</a>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Bayi</th>
                        <th>NIK</th>
                        <th>Nama Ibu</th>
                        <th>Tanggal Lahir</th>
                        <th>JK</th>
                        <th>Panjang</th>
                        <th>Berat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($data as $d)
                    <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->nama_bayi }}</td>
                    <td>{{ $d->nik }}</td>
                    <td>{{ $d->nama_ibu }}</td>
                    <td>{{ $d->tanggal_lahir }}</td>
                    <td>{{ $d->jenis_kelamin }}</td>
                    <td>{{ $d->panjang_badan }}</td>
                    <td>{{ $d->berat_badan }}</td>
                    <td>
                        <a href="/bayi/{{ $d->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                        <form action="/bayi/{{ $d->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>