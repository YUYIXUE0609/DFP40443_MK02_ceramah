<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ceramah Berbayar</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <div class="card title-card">
            <h1>Web & Teknologi Terkini</h1>
            <p>Bina Laman Web Canggih untuk Era Digital</p>
        </div>

        <div class="card">
            <h2>Penceramah</h2>
            <img src="penceramah.jpg">
            <p><strong>Nama:</strong> AZRAN BIN ABDUL RAZAK</p>
            <p><strong>Jawatan: </strong>Pensyarah</p>
            <p><strong>Kepakaran:</strong> Web Development & Cyber Security</p>
        </div>

        <div class="card">
            <h2>Sinopsis</h2>
            <p>
                Ceramah ini bertujuan memberi pendedahan kepada peserta tentang asas dan teknik
                pembangunan laman web secara profesional. Peserta akan mempelajari konsep reka bentuk,
                pengurusan sistem web dan aspek keselamatan untuk menghasilkan laman web yang berkualiti
                serta mesra pengguna.
            </p>
        </div>

        <div class="card">
            <h2>Logistik</h2>
            <p><strong>Tarikh:</strong> 28 Julai 2026</p>
            <p><strong>Masa:</strong> 9.00 pagi – 4.00 petang</p>
            <p><strong>Lokasi:</strong> Dewan Seri</p>
        </div>

        <div class="card">
            <h2>Yuran</h2>
            <p>RM 2,500.00 setiap slot</p>
        </div>

        <div class="card">
            <h2>Hubungan</h2>
            <p>Email: ceramah.projek@ptss.my</p>
            <p>Telefon: +607-1234567</p>
        </div>

        <div class="card form-card">
            <h2>Daftar Sekarang</h2>

            <form method="POST" action="pengesahan.php" enctype="multipart/form-data">

                <label>Nama Penuh</label>
                <input type="text" name="nama" required>

                <label>Email</label>
                <input type="email" name="email" required>

                <label>No Telefon</label>
                <input type="text" name="telefon" required>

                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="">Pilih</option>
                    <option>Pelajar</option>
                    <option>Pensyarah</option>
                    <option>Orang Awam</option>
                    <option>Korporat</option>
                </select>

                <label>Bilangan Slot</label>
                <input type="number" name="slot" min="1" required>

                <label>Bukti Bayaran</label>
                <input type="file" name="resit" required>

                <label>
                    <input type="checkbox" required> Setuju Terma & Syarat
                </label>

                <button type="submit">Hantar</button>
            </form>

        </div>

    </div>

</body>

</html>