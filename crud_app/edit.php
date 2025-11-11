<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM vehicles WHERE id = $id";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_kendaraan'];
    $jenis = $_POST['jenis'];
    $tahun = $_POST['tahun'];

    if ($_FILES['foto']['name'] != '') {
        $foto_baru = $_FILES['foto']['name'];
        $target = 'uploads/' . basename($foto_baru);

        unlink('uploads/' . $data['foto']);

        move_uploaded_file($_FILES['foto']['tmp_name'], $target);
    } else {
        $foto_baru = $data['foto']; 
    }

    $update = "UPDATE vehicles SET nama_kendaraan='$nama', jenis='$jenis', tahun='$tahun', foto='$foto_baru' WHERE id=$id";

    if (mysqli_query($conn, $update)) {
        header('Location: index.php');
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kendaraan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Edit Kendaraan</h2>

<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Nama Kendaraan</label>
        <input type="text" name="nama_kendaraan" class="form-control" value="<?php echo $data['nama_kendaraan']; ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Jenis</label>
        <select name="jenis" class="form-control" required>
            <option value="Motor" <?php if($data['jenis']=='Motor') echo 'selected'; ?>>Motor</option>
            <option value="Mobil" <?php if($data['jenis']=='Mobil') echo 'selected'; ?>>Mobil</option>
            <option value="Bus" <?php if($data['jenis']=='Bus') echo 'selected'; ?>>Bus</option>
            <option value="Truk" <?php if($data['jenis']=='Truk') echo 'selected'; ?>>Truk</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Tahun</label>
        <input type="number" name="tahun" class="form-control" value="<?php echo $data['tahun']; ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Foto Lama</label><br>
        <img src="uploads/<?php echo $data['foto']; ?>" width="120" class="mb-2"><br>

        <label class="form-label">Ganti Foto (opsional)</label>
        <input type="file" name="foto" class="form-control">
    </div>

    <button type="submit" name="submit" class="btn btn-success">Simpan Perubahan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

</body>
</html>
