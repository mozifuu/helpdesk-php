<?php
include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nama = $_POST['nama'];
    $laporan = $_POST['laporan'];

    $query = "INSERT INTO pengaduan (nama, laporan) VALUES ('$nama', '$laporan')";
    if (mysqli_query($conn, $query)) {
        echo "<div style='color:green;'><b>sukses!</b> Laporan dari <b>$nama</b> telah diterima: <i>$laporan</i></div><hr>";
    } else {
        echo "error: " . mysqli_error($conn);
    }
}

$ambil_data = mysqli_query($conn, "SELECT * FROM pengaduan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sistem Pengaduan -helpdesk-</title>
</head>
<style>
*, body {
    font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
    background: #fff;
    position: relative;
}

table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
th { background-color: #f2f2f2; }

.table-report form {
    display: block;
    width: 30%;
    padding: 20px;
    box-shadow: 0 6px 2px rgba(0,0,0,0.3);
    background: #e2f3e9;
    border-radius: 5px;
}

.table-report label { background: #e2f3e9; margin: 5px 25px; font-weight: bold;}

.table-report form input[type="text"], .table-report form textarea{
    width: 80%;
    padding: 10px;
    margin: 5px 25px;
    border: 1px solid #ccc;
    border-radius: 4px;
}
</style>
<body>
<div class="title-nav">
    <h1>Kirim Laporan Pengaduan</h1>
</div>

<div class="table-report">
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
</div>

<hr>

<div>
    <h2>Laporan Masuk</h2>
</div>
<table>
    <tr>
        <th>No</th>
        <th>Nama Pelapor</th>
        <th>Isi Laporan</th>
        <th>Aksi</th>
    </tr>
    <?php 
        $no = 1; 
        while ($row = mysqli_fetch_array($ambil_data)) { 
    ?>
    
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $row['nama']; ?></td>
        <td><?php echo $row['laporan']; ?></td>
        <td>
            <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus laporan ini?')">Hapus</a>
            <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
        </td>
    </tr>
    <?php } ?>
</table>
</body>
</html>