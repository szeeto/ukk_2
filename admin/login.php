    <?php
    include '../koneksi.php';
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Perpustakaan | Sekolah Digital</title>
        <link rel="stylesheet" href="../css/bootstrap.min.css">
    </head>
    <body class="light">
        <div class="container">
            <div class="row justify-content-center align-items-center vh-100">
                <div class="col-md-4">
                    <div class="card mt-5 shadow-lg">
                        <div class="card-header text-white text-center bg-primary">
                            <h5 class="mb-0">Login Perpustakaan</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="post">
                                <div class="mb-3">
                                    <input type="text" name="username" placeholder="Masukan Username Anda" class="form-control" required autofocus>
                                </div>
                                <div class="mb-3">
                                    <input type="password" name="password" placeholder="Masukan Password Anda" class="form-control" required>
                                </div>
                                <button type="submit" name="login" class="btn btn-success w-100">Login</button>
                            </form>
                            <?php
                            if(isset($_POST['login'])){
                                $q = mysqli_query($conn, "SELECT * FROM user WHERE username = '$_POST[username]' AND password = '$_POST[password]'");
                                $d = mysqli_fetch_assoc($q);
                                if($d){
                                    session_start();
                                    $_SESSION['id'] = $d['id'];
                                    $_SESSION['role'] = $d['role'];
                                    if($d['role'] == 'admin'){
                                        header("location:dashboard.php");
                                    } else{
                                        header("location:../user/dashboard.php");
                                    }
                                } else {
                                    echo "<div class='alert alert-danger mt-3'>Login Gagal, Periksa Kembali Username dan Password Anda</div>";
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
        </div>
        
    </body>
    </html>