<?php
$harga = 2500;

$nama = $_POST['nama'];
$email = $_POST['email'];
$telefon = $_POST['telefon'];
$kategori = $_POST['kategori'];
$slot = $_POST['slot'];
$jumlah = $harga * $slot;

$resitNama = '';
if (isset($_FILES['resit']) && $_FILES['resit']['error'] === 0) {
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $resitPath = $uploadDir . basename($_FILES['resit']['name']);
    move_uploaded_file($_FILES['resit']['tmp_name'], $resitPath);
    $resitNama = $resitPath;
}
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
            <img src="penceramah.jpg" alt="Penceramah">
            <p><strong>Ceramah:</strong> Web & Teknologi Terkini</p>
            <p><strong>Tarikh:</strong> 28 Julai 2026</p>
            <p><strong>Lokasi:</strong> Dewan Seri</p>
        </div>

        <div class="card">
            <p><strong>Nama:</strong> <?= htmlspecialchars($nama) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
            <p><strong>Telefon:</strong> <?= htmlspecialchars($telefon) ?></p>
            <p><strong>Kategori:</strong> <?= htmlspecialchars($kategori) ?></p>
            <p><strong>Slot:</strong> <?= htmlspecialchars($slot) ?></p>
            <p><strong>Jumlah:</strong> RM <?= number_format($jumlah, 2) ?></p>
        </div>

        <?php if ($resitNama): ?>
            <div class="card">
                <h3>Bukti Bayaran</h3>
                <p>Fail dihantar: <?= basename($resitNama) ?></p>
                <?php if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $resitNama)): ?>
                    <img src="<?= $resitNama ?>" alt="Bukti Bayaran" style="max-width: 300px; margin-top: 10px;">
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </div>
</body>

</html>