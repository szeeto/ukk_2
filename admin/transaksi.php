<?php
include '../koneksi.php';
?>
<link rel="stylesheet" href="../css/bootstrap.min.css">
<div class="container mt-4">
    <h4>Daftar Transaksi</h4>
    <table class="table table-striped table-bordered">
        <tr class="table-primary">
            <th>No</th>
            <th>Nama Anggota</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>
        <?php
        $q = mysqli_query($conn, "SELECT transaksi.*, user.nama, buku.judul FROM transaksi
            JOIN user ON transaksi.id_user = user.id
            JOIN buku ON transaksi.id_buku = buku.id");

            while($d = mysqli_fetch_array($q)) {
            echo "<tr>
                <td>".$d['id']."</td>
                <td>".htmlspecialchars($d['nama'])."</td>
                <td>".htmlspecialchars($d['judul'])."</td>
                <td>".$d['tanggal_pinjam']."</td>
                <td>".$d['tanggal_kembali']."</td>
                <td>".$d['status']."</td>
            </tr>";
            }
        ?>
    </table>
    <a href="dashboard.php" class="btn btn-info">⬅️ kembali</a>
</div>