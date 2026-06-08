<!DOCTYPE html>
<html>
<head>
    <title>Data Customer</title>
</head>
<body>

<h1>Data Customer</h1>

<a href="{{ route('customers.create') }}">
    Tambah Customer
</a>

<table border="1">
    <tr>
        <th>Kode</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

    @foreach($customers as $customer)
    <tr>
        <td>{{ $customer->kode }}</td>
        <td>{{ $customer->nama }}</td>
        <td>{{ $customer->email }}</td>
        <td>
            Edit | Hapus
        </td>
    </tr>
    @endforeach

</table>

</body>
</html>