<?php include "db.php"; ?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Mahasiswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="navbar">
    <h2>🎓 CRUD Mahasiswa</h2>
  </div>

  <div class="container">
    <h1>📚 Data Mahasiswa</h1>

    <!-- Notifikasi -->
    <?php if(isset($_GET['status'])): ?>
      <div class="alert <?= $_GET['status']=="success" || $_GET['status']=="updated" || $_GET['status']=="deleted" ? "alert-success" : "alert-error" ?>">
        <?php 
          if($_GET['status']=="success") echo "✅ Data berhasil ditambahkan!";
          elseif($_GET['status']=="updated") echo "✏️ Data berhasil diperbarui!";
          elseif($_GET['status']=="deleted") echo "🗑️ Data berhasil dihapus!";
          else echo "❌ Terjadi kesalahan!";
        ?>
      </div>
    <?php endif; ?>

    <a class="btn btn-add" href="tambah.php">➕ Tambah Mahasiswa</a>

    <?php
    // Pagination
    $batas = 10; 
    $halaman = isset($_GET['hal']) ? (int)$_GET['hal'] : 1;
    $mulai = ($halaman - 1) * $batas;

    $total = $conn->query("SELECT COUNT(*) as total FROM mahasiswa")->fetch_assoc()['total'];
    $pages = ceil($total / $batas);

    $stmt = $conn->prepare("SELECT * FROM mahasiswa ORDER BY id DESC LIMIT ?, ?");
    $stmt->bind_param("ii", $mulai, $batas);
    $stmt->execute();
    $result = $stmt->get_result();
    ?>

    <table>
      <thead>
        <tr>
          <th>ID</th><th>NIM</th><th>Nama</th><th>Prodi</th><th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= $row['nim'] ?></td>
              <td><?= $row['nama'] ?></td>
              <td><?= $row['prodi'] ?></td>
              <td>
                <a class='btn btn-edit' href='edit.php?id=<?= $row['id'] ?>'>✏️ Edit</a>
                <a class='btn btn-del' href='hapus.php?id=<?= $row['id'] ?>' onclick="return confirm('Yakin hapus?')">🗑️ Hapus</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="5">Belum ada data</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="pagination">
      <?php for($i=1;$i<=$pages;$i++): ?>
        <a class="page-link <?= ($i==$halaman)?'active':'' ?>" href="?hal=<?= $i ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  </div>
</body>
</html>
