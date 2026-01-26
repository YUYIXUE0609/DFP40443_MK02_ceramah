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
<img src="images/penceramah.jpg">
<p><strong>Ceramah:</strong> Web 3.0 & Teknologi Terkini</p>
<p><strong>Tarikh:</strong> 28 Julai 2026</p>
<p><strong>Lokasi:</strong> Dewan Seri</p>
</div>

<div class="card">
<p>Nama: <?= $nama ?></p>
<p>Email: <?= $email ?></p>
<p>Telefon: <?= $telefon ?></p>
<p>Kategori: <?= $kategori ?></p>
<p>Slot: <?= $slot ?></p>
<p><strong>Jumlah: RM <?= number_format($jumlah,2) ?></strong></p>
</div>

</div>

</body>
</html>
