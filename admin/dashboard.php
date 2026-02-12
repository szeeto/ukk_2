<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <title>Dashboard Admin</title>
</head>
<body>
    <div class="container mt-4">
        <h4>Dashboard Admin</h4>
        <a href="buku.php" class="btn btn-primary">Data Buku</a>
        <a href="anggota.php" class="btn btn-info">Data Anggota</a>
        <a href="transaksi.php" class="btn btn-warning">Data Peminjaman</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</body>
</html>