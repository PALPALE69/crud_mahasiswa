<?php
include "db.php";

$id   = $_POST['id'];
$nim  = $_POST['nim'];
$nama = $_POST['nama'];
$prodi= $_POST['prodi'];

$stmt = $conn->prepare("UPDATE mahasiswa SET nim=?, nama=?, prodi=? WHERE id=?");
$stmt->bind_param("sssi", $nim, $nama, $prodi, $id);

if ($stmt->execute()) {
    header("Location: index.php?status=updated");
} else {
    header("Location: index.php?status=error");
}
$stmt->close();
?>
