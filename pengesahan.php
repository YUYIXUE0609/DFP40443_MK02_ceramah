<?php
// Tetapkan harga seunit
$harga_seunit = 2500;

// Tangkap data dari borang
$nama     = $_POST['nama'];
$email    = $_POST['email'];
$telefon  = $_POST['telefon'];
$kategori = $_POST['kategori'];
$slot     = $_POST['slot'];

// Kira jumlah yuran
$jumlah = $harga_seunit * $slot;
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Pengesahan Pendaftaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f3;
        }
        .box {
            width: 60%;
            margin: 50px auto;
            background: white;
            padding: 20px;
        }
        h2 {
            color: #333;
        }
        p {
            margin: 8px 0;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Pengesahan Pendaftaran Ceramah</h2>

    <p><strong>Nama Penuh:</strong> <?php echo $nama; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>No Telefon:</strong> <?php echo $telefon; ?></p>
    <p><strong>Kategori Peserta:</strong> <?php echo $kategori; ?></p>
    <p><strong>Bilangan Slot:</strong> <?php echo $slot; ?></p>

    <hr>

    <p><strong>Harga Seunit:</strong> RM <?php echo $harga_seunit; ?></p>
    <p><strong>Jumlah Yuran:</strong> RM <?php echo $jumlah; ?></p>

    <p><em>Terima kasih kerana mendaftar.</em></p>
</div>

</body>
</html>
