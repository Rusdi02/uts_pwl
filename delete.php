<?php
include 'config.php';

if(isset($_GET['nim'])){
    $nim = mysqli_real_escape_string($koneksi, $_GET['nim']);
    mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE nim='$nim'");
}
header("Location: index.php");
exit;