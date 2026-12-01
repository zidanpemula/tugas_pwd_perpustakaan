<!--Ibnu Zidan F.F
    250302045 
    pert10-->
<?php
if (isset($_GET["id"])) {
    require_once "koneksi.php";

    $id = (int)$_GET["id"];

    $sql  = "DELETE FROM anggota WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: data.php?status=hapus_sukses");
            exit;
        }

        mysqli_stmt_close($stmt);
        mysqli_close($koneksi);
        header("Location: data.php?status=hapus_gagal");
        exit;
    } else {
        mysqli_close($koneksi);
        header("Location: data.php");
        exit;
    }
} else {
    header("Location: data.php");
    exit;
}
?>