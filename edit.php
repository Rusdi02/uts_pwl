<?php
include 'config.php';

if(!isset($_GET['nim'])){
    header("Location: index.php");
    exit;
}

$nim_lama = mysqli_real_escape_string($koneksi, $_GET['nim']);
$result = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim='$nim_lama'");
if(mysqli_num_rows($result) == 0){
    header("Location: index.php");
    exit;
}
$mahasiswa = mysqli_fetch_assoc($result);

$error = '';
if(isset($_POST['submit'])){
    $nim_baru = mysqli_real_escape_string($koneksi, $_POST['nim']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nim_lama_post = mysqli_real_escape_string($koneksi, $_POST['nim_lama']);

    if($nim_baru !== $nim_lama_post){
        $cek = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE nim='$nim_baru'");
        if(mysqli_num_rows($cek) > 0){
            $error = "NIM baru sudah terdaftar!";
        }
    }

    if(!$error){
        $query = "UPDATE mahasiswa SET nim='$nim_baru', nama='$nama' WHERE nim='$nim_lama_post'";
        if(mysqli_query($koneksi, $query)){
            header("Location: index.php");
            exit;
        } else {
            $error = "Error: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-4">
    <h2>Edit Mahasiswa</h2>
    <?php if($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="POST" autocomplete="off">
        <input type="hidden" name="nim_lama" value="<?= htmlspecialchars($mahasiswa['nim']); ?>" />

        <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input type="text" id="nim" name="nim" class="form-control" value="<?= htmlspecialchars($mahasiswa['nim']); ?>" required maxlength="20">
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" id="nama" name="nama" class="form-control" value="<?= htmlspecialchars($mahasiswa['nama']); ?>" required maxlength="100">
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
