<?php
include "db.php";
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>✏️ Edit Mahasiswa</h1>
    <form method="post" action="update.php" class="form-box">
      <input type="hidden" name="id" value="<?= $data['id'] ?>">
      
      <label>NIM</label>
      <input type="text" name="nim" value="<?= $data['nim'] ?>" required>
      
      <label>Nama</label>
      <input type="text" name="nama" value="<?= $data['nama'] ?>" required>
      
      <label>Prodi</label>
      <input type="text" name="prodi" value="<?= $data['prodi'] ?>" required>
      
      <button type="submit" class="btn btn-edit">Update</button>
      <a href="index.php" class="btn btn-back">⬅ Kembali</a>
    </form>
  </div>
</body>
</html>
