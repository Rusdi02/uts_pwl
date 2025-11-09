<?php
include 'config.php';

$mahasiswas = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nim ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-4">Data Mahasiswa</h2>
    <a href="create.php" class="btn btn-primary mb-3">Tambah Mahasiswa</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Opsi</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($mahasiswas)): ?>
            <tr>
                <td><?= htmlspecialchars($row['nim']); ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td>
                    <a href="edit.php?nim=<?= urlencode($row['nim']); ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete.php?nim=<?= urlencode($row['nim']); ?>" onclick="return confirm('Hapus mahasiswa ini?')" class="btn btn-danger btn-sm">Hapus</a>
                    <a href="nilai.php?nim=<?= urlencode($row['nim']); ?>" class="btn btn-info btn-sm">Nilai</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>