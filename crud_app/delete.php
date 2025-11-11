<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT foto FROM vehicles WHERE id = $id";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

unlink('uploads/' . $data['foto']);

$delete = "DELETE FROM vehicles WHERE id = $id";
mysqli_query($conn, $delete);

header('Location: index.php');
exit;
?>