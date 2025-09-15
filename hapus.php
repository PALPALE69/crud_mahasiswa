<?php
include "db.php";
$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM mahasiswa WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php?status=deleted");
} else {
    header("Location: index.php?status=error");
}
$stmt->close();
?>
