<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Bayi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body">

            <h3>Edit Data Bayi</h3>

            <form action="/bayi/{{ $data->id }}" method="POST">
                @csrf
                @method('PUT')

                <input type="text" name="nama_bayi" value="{{ $data->nama_bayi }}" class="form-control mb-2">
                <input type="text" name="nik" value="{{ $data->nik }}" class="form-control mb-2">
                <input type="text" name="nama_ibu" value="{{ $data->nama_ibu }}" class="form-control mb-2">

                <button class="btn btn-warning">Update</button>
                <a href="/bayi" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>

</body>
</html>