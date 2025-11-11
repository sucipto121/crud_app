<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_kendaraan'];
    $jenis = $_POST['jenis'];
    $tahun = $_POST['tahun'];

    $foto = $_FILES['foto']['name'];
    $target = 'uploads/' . basename($foto);

    if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
        $sql = "INSERT INTO vehicles (nama_kendaraan, jenis, tahun, foto) VALUES ('$nama', '$jenis', '$tahun', '$foto')";
        if (mysqli_query($conn, $sql)) {
            header('Location: index.php');
        } else {
            echo 'Error: ' . mysqli_error($conn);
        }
    } else {
        echo 'Upload file gagal!';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kendaraan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Tambah Kendaraan</h2>

<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Nama Kendaraan</label>
        <input type="text" name="nama_kendaraan" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Jenis</label>
        <select name="jenis" class="form-control" required>
            <option value="Motor">Motor</option>
            <option value="Mobil">Mobil</option>
            <option value="Bus">Bus</option>
            <option value="Truk">Truk</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Tahun</label>
        <input type="number" name="tahun" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Foto Kendaraan</label>
        <input type="file" name="foto" class="form-control" required>
    </div>

    <button type="submit" name="submit" class="btn btn-success">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

</body>
</html>