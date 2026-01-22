<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Ceramah Profesional</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 80%;
            margin: auto;
            background: white;
            padding: 20px;
        }
        h1, h2 {
            color: #333;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
        button {
            margin-top: 15px;
            padding: 10px;
            background: #007BFF;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- FASA 1: MAKLUMAT CERAMAH -->
    <h1>Ceramah Pembangunan Profesional</h1>

    <h2>Penceramah</h2>
    <p><strong>Nama:</strong> Dr. Ahmad Bin Ali</p>
    <p><strong>Kepakaran:</strong> Teknologi Maklumat & Pembangunan Sistem</p>

    <h2>Sinopsis</h2>
    <p>
        Ceramah ini memberi pendedahan kepada peserta mengenai kemahiran
        profesional dalam bidang teknologi maklumat serta peluang kerjaya.
    </p>

    <h2>Logistik</h2>
    <p><strong>Tarikh:</strong> 15 Mei 2026</p>
    <p><strong>Masa:</strong> 9.00 pagi – 4.00 petang</p>
    <p><strong>Lokasi:</strong> Dewan Utama PTSS</p>

    <h2>Yuran</h2>
    <p><strong>RM 2500.00</strong> setiap slot</p>

    <h2>Hubungan</h2>
    <p>Email: ceramah@ptss.edu.my</p>
    <p>Telefon: 04-1234567</p>

    <hr>

    <!-- FASA 2: BORANG TEMPAHAN -->
    <h2>Borang Pendaftaran</h2>

    <form action="pengesahan.php" method="POST" enctype="multipart/form-data">

        <label>Nama Penuh</label>
        <input type="text" name="nama" required>

        <label>Alamat E-mel</label>
        <input type="email" name="email" required>

        <label>Nombor Telefon</label>
        <input type="text" name="telefon" required>

        <label>Kategori Peserta</label>
        <select name="kategori" required>
            <option value="">-- Pilih --</option>
            <option value="Pelajar">Pelajar</option>
            <option value="Pensyarah">Pensyarah</option>
            <option value="Orang Awam">Orang Awam</option>
            <option value="Korporat">Korporat</option>
        </select>

        <label>Bilangan Slot</label>
        <input type="number" name="slot" min="1" required>

        <label>Bukti Pembayaran</label>
        <input type="file" name="resit" required>

        <label>
            <input type="checkbox" name="terma" required>
            Saya bersetuju dengan terma dan syarat
        </label>

        <button type="submit">Hantar</button>

    </form>

</div>

</body>
</html>
