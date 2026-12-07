<!--Ibnu Zidan F.F
    250302045 
    pert10-->
<?php

require_once "koneksi.php";

$username = "admin";
$password = "admin123";
$nama_lengkap = "Administrator";

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_lengkap);

if (mysqli_stmt_execute($stmt)) {
    echo "user";
} else {
    echo "Gagal" . mysqli_stmt_error($stmt);
}