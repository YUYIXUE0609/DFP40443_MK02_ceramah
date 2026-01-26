<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Ceramah Kemahiran Digital</title>

<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h1>Ceramah Kemahiran Digital</h1>

<img src="images/penceramah.jpg" alt="Penceramah">

<p><strong>Penceramah:</strong> En. Ahmad Ali</p>
<p><strong>Kepakaran:</strong> Teknologi Maklumat</p>

<p><strong>Tarikh:</strong> 20 Mei 2026</p>
<p><strong>Masa:</strong> 9.00 pagi – 4.00 petang</p>
<p><strong>Lokasi:</strong> Dewan PTSS</p>

<p><strong>Yuran:</strong> RM2500 setiap slot</p>

<hr>

<h2>Borang Pendaftaran</h2>

<form id="borang">

<label>Nama Penuh</label>
<input type="text" id="nama" required>

<label>Email</label>
<input type="email" id="email" required>

<label>No Telefon</label>
<input type="text" id="telefon" required>

<label>Kategori Peserta</label>
<select id="kategori" required>
    <option value="">Pilih</option>
    <option>Pelajar</option>
    <option>Pensyarah</option>
    <option>Orang Awam</option>
    <option>Korporat</option>
</select>

<label>Bilangan Slot</label>
<input type="number" id="slot" min="1" required>

<label>
<input type="checkbox" id="terma" required>
Setuju terma & syarat
</label>

<button type="submit">Hantar</button>
</form>

<div id="paparan" class="result-card"></div>

</div>

<script>
document.getElementById("borang").addEventListener("submit", function(e){
    e.preventDefault();

    let nama = namaInput = document.getElementById("nama").value;
    let email = document.getElementById("email").value;
    let telefon = document.getElementById("telefon").value;
    let kategori = document.getElementById("kategori").value;
    let slot = document.getElementById("slot").value;

    let harga = 2500;
    let jumlah = harga * slot;

    document.getElementById("paparan").innerHTML = `
        <h3>Pengesahan Pendaftaran</h3>
        <p><strong>Ceramah:</strong> Kemahiran Digital</p>
        <p><strong>Tarikh:</strong> 20 Mei 2026</p>
        <p><strong>Lokasi:</strong> Dewan PTSS</p>
        <hr>
        <p>Nama: ${nama}</p>
        <p>Email: ${email}</p>
        <p>Telefon: ${telefon}</p>
        <p>Kategori: ${kategori}</p>
        <p>Slot: ${slot}</p>
        <p><strong>Jumlah Bayaran: RM ${jumlah}</strong></p>
    `;
});
</script>

</body>
</html>

