<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'config.php';

if(!isset($_GET['nim'])){
    header("Location: index.php");
    exit;
}

$nim = mysqli_real_escape_string($koneksi, $_GET['nim']);

$result_mahasiswa = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim='$nim'");
if(mysqli_num_rows($result_mahasiswa) == 0){
    header("Location: index.php");
    exit;
}
$mahasiswa = mysqli_fetch_assoc($result_mahasiswa);

$error = '';
if(isset($_POST['submit'])){
    $kode_matkul = mysqli_real_escape_string($koneksi, $_POST['kode_matkul']);
    $nilai = intval($_POST['nilai']);
    $sks = intval($_POST['sks']);

    if($kode_matkul == '' || $nilai < 0 || $sks < 1) {
        $error = "Data nilai tidak valid!";
    } else {
        $query = "INSERT INTO nilai (nim, kode_matkul, nilai, sks) VALUES ('$nim', '$kode_matkul', $nilai, $sks)";
        if(mysqli_query($koneksi, $query)){
            header("Location: nilai.php?nim=$nim");
            exit;
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
}

if(isset($_GET['delete'])){
    $del_id = intval($_GET['delete']);
    mysqli_query($koneksi, "DELETE FROM nilai WHERE id=$del_id");
    header("Location: nilai.php?nim=$nim");
    exit;
}

$nilais = mysqli_query($koneksi, "SELECT * FROM nilai WHERE nim='$nim' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Nilai Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-4">
    <h2>Nilai Mahasiswa: <?= htmlspecialchars($mahasiswa['nama']); ?> (<?= htmlspecialchars($nim); ?>)</h2>
    <a href="index.php" class="btn btn-secondary mb-3">Kembali</a>

    <?php if($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" class="row g-3 mb-4" autocomplete="off">
        <div class="col-md-3">
            <input type="text" class="form-control" name="kode_matkul" placeholder="Kode Matkul" maxlength="10" required>
        </div>
        <div class="col-md-2">
            <input type="number" class="form-control" name="nilai" placeholder="Nilai" min="0" max="100" required>
        </div>
        <div class="col-md-2">
            <input type="number" class="form-control" name="sks" placeholder="SKS" min="1" required>
        </div>
        <div class="col-md-auto">
            <button type="submit" name="submit" class="btn btn-primary">Tambah Nilai</button>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Kode Matkul</th>
                <th>Nilai</th>
                <th>SKS</th>
                <th>Opsi</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($nilais)): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['kode_matkul']); ?></td>
                <td><?= $row['nilai']; ?></td>
                <td><?= $row['sks']; ?></td>
                <td>
                    <a href="nilai.php?nim=<?= urlencode($nim); ?>&delete=<?= $row['id']; ?>" onclick="return confirm('Hapus nilai ini?')" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>