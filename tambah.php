<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>➕ Tambah Mahasiswa</h1>
    <form method="post" action="simpan.php" class="form-box">
      <label>NIM</label>
      <input type="text" name="nim" required>
      
      <label>Nama</label>
      <input type="text" name="nama" required>
      
      <label>Prodi</label>
      <input type="text" name="prodi" required>
      
      <button type="submit" class="btn btn-add">Simpan</button>
      <a href="index.php" class="btn btn-back">⬅ Kembali</a>
    </form>
  </div>
</body>
</html>
