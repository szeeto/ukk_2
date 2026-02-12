<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){
    if($_POST['id']== ''){
        mysqli_query($conn, "INSERT INTO user VALUES ('', '$_POST[nama]', '$_POST[username]', '$_POST[password]', 'user')");
    } else {
        mysqli_query($conn, "UPDATE user SET 
        nama = '$_POST[nama]',
        username = '$_POST[username]',
        password = '$_POST[password]'
        WHERE id = '$_POST[id]'");
    }
    header("location:anggota.php");
}
if (isset($_GET['hapus'])){
    mysqli_query($conn, "DELETE FROM user WHERE id = '$_GET[hapus]'");
    header("location:anggota.php");
}
// Inisialisasi array kosong untuk edit
$edit = ['id' => '', 'nama' => '', 'username' => '', 'password' => ''];
if(isset($_GET['edit'])){
    $q=mysqli_query($conn, "SELECT * FROM user WHERE id = '$_GET[edit]'");
    $edit=mysqli_fetch_array($q);
}
?>
<link rel="stylesheet" href="../css/bootstrap.min.css">
<div class="container mt-4">
    <h4>CRUD Data Anggota</h4>
    <form  method="post" class="row g-2 mb-3">
        <input type="hidden" name="id" value="<?= $edit['id'] ?>">
        <div class="col-md-4">
            <input type="text" name="nama" class="form-control" placeholder="Nama Anggota" value="<?= $edit['nama'] ?>" required>
        </div>
        <div class="col-md-4">
            <input type="text" name="username" class="form-control" placeholder="Username" value="<?= $edit['username'] ?>" required>
        </div>
        <div class="col-md-4">
            <input type="password" name="password" class="form-control" placeholder="Password" value="<?= $edit['password'] ?>" required>
        </div>
        <div class="col-md-2">
            <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan</button>
        </div>
    </form>
</div>

<table class="table table-bordered">
    <tr class="table-primary">
        <th>No</th>
        <th>Nama</th>
        <th>Username</th>
        <th>Aksi</th>
    </tr>

<?php
// Ambil data anggota yang role-nya user
$q = mysqli_query($conn, "SELECT * FROM user WHERE role='user' ORDER BY id DESC");
$no = 1;
while($d = mysqli_fetch_array($q)) {
?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= htmlspecialchars($d['nama']) ?></td>
        <td><?= htmlspecialchars($d['username']) ?></td>
        <td>
            <a href="?edit=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="?hapus=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">Hapus</a>
        </td>
    </tr>
<?php
}
?>
</table>
<a href="dashboard.php" class="btn btn-info">⬅️ kembali</a>