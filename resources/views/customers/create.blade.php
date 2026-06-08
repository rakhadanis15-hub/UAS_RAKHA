<!DOCTYPE html>
<html>
<head>
    <title>Tambah Customer</title>
</head>
<body>

<h2>Tambah Customer</h2>

<form action="{{ route('customers.store') }}" method="POST">
    @csrf

    <p>Kode</p>
    <input type="text" name="kode">

    <p>Nama</p>
    <input type="text" name="nama">

    <p>Alamat</p>
    <textarea name="alamat"></textarea>

    <p>Telepon</p>
    <input type="text" name="telepon">

    <p>Email</p>
    <input type="email" name="email">

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>

</body>
</html>