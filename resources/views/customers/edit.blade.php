<!DOCTYPE html>

<html>
<head>
    <title>Edit Customer</title>
</head>
<body>

<h2>Edit Customer</h2>

<form action="{{ route('customers.update', $customer->id) }}" method="POST">
    @csrf
    @method('PUT')

```
<p>Kode</p>
<input type="text" name="kode" value="{{ $customer->kode }}">

<p>Nama</p>
<input type="text" name="nama" value="{{ $customer->nama }}">

<p>Alamat</p>
<textarea name="alamat">{{ $customer->alamat }}</textarea>

<p>Telepon</p>
<input type="text" name="telepon" value="{{ $customer->telepon }}">

<p>Email</p>
<input type="email" name="email" value="{{ $customer->email }}">

<br><br>

<button type="submit">
    Update
</button>

<a href="{{ route('customers.index') }}">
    Kembali
</a>
```

</form>

</body>
</html>
