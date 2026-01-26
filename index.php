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

<section class="komponen">
<h1>Ceramah Kemahiran Digital</h1>
</section>

<section class="komponen">
<h2>Penceramah</h2>
<img src="images/penceramah.jpg">
<p><strong>Nama:</strong> AZRAN BIN ABDUL RAZAK</p>
<p><strong>Jawatan:</strong> Pensyarah Kanan</p>
<p><strong>Kepakaran:</strong> Web Development & Cyber Security</p>
</section>

<section class="komponen">
<h2>Sinopsis</h2>
<p>
Ceramah ini memberi pendedahan tentang teknologi web terkini,
pembangunan laman profesional dan trend digital masa depan
untuk meningkatkan kemahiran peserta.
</p>
</section>

<section class="komponen">
<h2>Logistik</h2>
<p><strong>Tarikh:</strong> 28 Julai 2026</p>
<p><strong>Masa:</strong> 9.00 pagi – 4.00 petang</p>
<p><strong>Lokasi:</strong> Dewan Seri</p>
</section>

<section class="komponen">
<h2>Yuran</h2>
<p>RM 2,500 setiap slot</p>
</section>

<section class="komponen">
<h2>Hubungan</h2>
<p>Email: ceramah.projek@ptss.my</p>
<p>Telefon: 07-1234567</p>
</section>

<section class="borang-seksyen">
<h2>Daftar Sekarang</h2>

<form method="POST" action="pengesahan.php">

<div class="kumpulan-borang">
<label>Nama Penuh</label>
<input type="text" name="nama" required>
</div>

<div class="kumpulan-borang">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="kumpulan-borang">
<label>No Telefon</label>
<input type="text" name="telefon" required>
</div>

<div class="kumpulan-borang">
<label>Kategori Peserta</label>
<select name="kategori" required>
<option value="">Pilih</option>
<option>Pelajar</option>
<option>Pensyarah</option>
<option>Orang Awam</option>
<option>Korporat</option>
</select>
</div>

<div class="kumpulan-borang">
<label>Bilangan Slot</label>
<input type="number" name="slot" min="1" required>
</div>

<div class="kumpulan-borang">
<input type="checkbox" required> Setuju terma & syarat
</div>

<button type="submit">Hantar Pendaftaran</button>

</form>
</section>

</div>
</body>
</html>
