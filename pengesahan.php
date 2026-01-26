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
<title>Pengesahan</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="confirm-box">

<h2>Pengesahan Pendaftaran</h2>

<img src="images/penceramah.jpg">

<p><strong>Ceramah:</strong> Web 3.0 & Teknologi Terkini</p>
<p><strong>Tarikh:</strong> 28 Julai 2026</p>
<p><strong>Lokasi:</strong> Dewan Seri</p>

<hr>

<p>Nama: <?php echo $nama; ?></p>
<p>Email: <?php echo $email; ?></p>
<p>Telefon: <?php echo $telefon; ?></p>
<p>Kategori: <?php echo $kategori; ?></p>
<p>Slot: <?php echo $slot; ?></p>

<h3>Jumlah Bayaran: RM <?php echo $jumlah; ?></h3>

</div>

</body>
</html>
