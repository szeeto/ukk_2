<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){
    if($_POST['id'] == ""){
        mysqli_query($conn, "INSERT INTO buku VALUES ('', '$_POST[judul]', '$_POST[pengarang]', '$_POST[penerbit]', '$_POST[tahun_terbit]', '$_POST[stok]')");
    } else{
        mysqli_query($conn, "UPDATE buku SET 
            judul = '$_POST[judul]',
            pengarang = '$_POST[pengarang]',
            penerbit = '$_POST[penerbit]',
            tahun_terbit = '$_POST[tahun_terbit]',
            stok = '$_POST[stok]'
            WHERE id = '$_POST[id]'");
    }
    header("location:buku.php");
}

if (isset($_GET['hapus'])){
    mysqli_query($conn, "DELETE FROM buku WHERE id = '$_GET[hapus]'");
    header("location:buku.php");
}
$edit = ['id' => '', 'judul' => '', 'pengarang' => '', 'penerbit' => '', 'tahun_terbit' => '', 'stok' => ''];
if(isset($_GET['edit'])){
    $q=mysqli_query($conn, "SELECT * FROM buku WHERE id = '$_GET[edit]'");
    $edit=mysqli_fetch_array($q);
}
?>
<link rel="stylesheet" href="../css/bootstrap.min.css">
<div class="container mt-4 ">
    <h4>CRUD Data Buku</h4>
    <form  method="post" class="row g-2 mb-3 p-3">
        <input type="hidden" name="id" value="<?= $edit['id'] ?>">
        <div class="col-md-3">
            <input type="text" name="judul" class="form-control" placeholder="Judul Buku" value="<?= $edit['judul'] ?>" required>
        </div>
        <div class="col-md-3">
            <input type="text" name="pengarang" class="form-control" placeholder="Pengarang" value="<?= $edit['pengarang'] ?>" required>
        </div>
        <div class="col-md-2">
            <input type="text" name="penerbit" class="form-control" placeholder="Penerbit" value="<?= $edit['penerbit'] ?>" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="tahun_terbit" class="form-control" placeholder="Tahun" value="<?= $edit['tahun_terbit'] ?>" required>
        </div>
        <div class="col-md-1">
            <input type="number" name="stok" class="form-control" placeholder="Stok" value="<?= $edit['stok'] ?>" required>
        </div>
        <div class="col-md-2">
            <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan</button>
        </div>
    </form>
    <!-- Tabel Data Buku -->
    <table class="table table-bordered mt-3">
        <tr class="table-primary text-center">
            <th>No</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Penerbit</th>
            <th>Tahun Terbit</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php
        $q = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
        $no = 1;
        while($d = mysqli_fetch_array($q)) {
        ?>
        <tr class="text-center">
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($d['judul']) ?></td>
            <td><?= htmlspecialchars($d['pengarang']) ?></td>
            <td><?= htmlspecialchars($d['penerbit']) ?></td>
            <td><?= htmlspecialchars($d['tahun_terbit']) ?></td>
            <td><?= htmlspecialchars($d['stok']) ?></td>
            <td>
                <a href="?edit=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="?hapus=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <a href="dashboard.php" class="btn btn-info">⬅️ kembali</a>
</div>