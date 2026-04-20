<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Bayi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body">

            <h3 class="mb-4">Tambah Data Bayi</h3>

            <form action="/bayi" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Nama Bayi</label>
                    <input type="text" name="nama_bayi" class="form-control">
                </div>

                <div class="mb-3">
                    <label>NIK</label>
                    <input type="text" name="nik" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Nama Ibu</label>
                    <input type="text" name="nama_ibu" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Panjang Badan</label>
                    <input type="text" name="panjang_badan" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Berat Badan</label>
                    <input type="text" name="berat_badan" class="form-control">
                </div>

                <button class="btn btn-success">Simpan</button>
                <a href="/bayi" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>