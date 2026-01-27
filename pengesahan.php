<?php
$harga = 2500;

$nama = $_POST['nama'];
$email = $_POST['email'];
$telefon = $_POST['telefon'];
$kategori = $_POST['kategori'];
$slot = $_POST['slot'];

$jumlah = $harga * $slot;
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengesahan</title>

<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="card title-card">
<h2>Pengesahan Pendaftaran</h2>
</div>

<div class="card">

<form>

<label>Nama</label>
<input type="text" value="<?= $nama ?>" readonly>

<label>Email</label>
<input type="text" value="<?= $email ?>" readonly>

<label>Telefon</label>
<input type="text" value="<?= $telefon ?>" readonly>

<label>Kategori</label>
<input type="text" value="<?= $kategori ?>" readonly>

<label>Bilangan Slot</label>
<input type="text" value="<?= $slot ?>" readonly>

<label>Jumlah Bayaran (RM)</label>
<input type="text" value="<?= number_format($jumlah,2) ?>" readonly>

</form>

</div>

</div>

</body>
</html>
