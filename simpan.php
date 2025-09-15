<?php
include "db.php";

$nim  = $_POST['nim'];
$nama = $_POST['nama'];
$prodi= $_POST['prodi'];

$stmt = $conn->prepare("INSERT INTO mahasiswa (nim, nama, prodi) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nim, $nama, $prodi);

if ($stmt->execute()) {
    header("Location: index.php?status=success");
} else {
    header("Location: index.php?status=error");
}
$stmt->close();
?>
