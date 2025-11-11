<?php
include 'db.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

$limit = 5;
$page = isset($_GET['page']) ? $_GET['page'] : 1;
$start = ($page - 1) * $limit;

$countSql = "SELECT COUNT(*) AS total FROM vehicles WHERE nama_kendaraan LIKE '%$search%'";
$countResult = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countResult);
$total = $countRow['total'];
$pages = ceil($total / $limit);

$sql = "SELECT * FROM vehicles WHERE nama_kendaraan LIKE '%$search%' LIMIT $start, $limit";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kendaraan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2 class="mb-3">Data Kendaraan</h2>

<form class="mb-3" method="GET">
    <input type="text" name="search" class="form-control" placeholder="Cari kendaraan..." value="<?php echo $search; ?>">
</form>

<a href="add.php" class="btn btn-primary mb-3">+ Tambah Kendaraan</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Kendaraan</th>
            <th>Jenis</th>
            <th>Tahun</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nama_kendaraan']; ?></td>
            <td><?php echo $row['jenis']; ?></td>
            <td><?php echo $row['tahun']; ?></td>
            <td><img src="uploads/<?php echo $row['foto']; ?>" width="80"></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<nav>
<ul class="pagination">
<?php for ($i = 1; $i <= $pages; $i++) { ?>
    <li class="page-item <?php echo ($i == $page) ? 'active' : '';?>">
        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
    </li>
<?php } ?>
</ul>
</nav>
</body>
</html>
