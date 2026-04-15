<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nama = $_POST['nama'];
    $laporan = $_POST['laporan'];

    echo "<div style='color:green;'><b>sukses!</b> Laporan dari <b>$nama</b> telah diterima: <i>$laporan</i></div><hr>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sistem Pengaduan -helpdesk-</title>
</head>
<body>
<div class="title-nav">
    <h1>Kirim Laporan Pengaduan</h1>
</div>

<form method="POST">
    <label>Nama Anda</label>
    <br>
    <input type="text" name="nama" placeholder="Masukkan nama anda...">
    <br>
    <br>
    <label>Isi Laporan</label>
    <br>
    <textarea name="laporan" placeholder="Tuliskan kendala anda di sini..."></textarea>
    <br>
    <br>
    <button type="submit">Kirim Laporan</button>
</form>
</body>
</html>