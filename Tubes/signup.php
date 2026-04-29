<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "priangan");

if(isset($_POST['signup'])){
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $pass = md5($_POST['password']);

    // cek email sudah ada
    $exist = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");
    if(mysqli_num_rows($exist) > 0){
        $error = "Email sudah digunakan!";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO users VALUES('', '$nama', '$email', '$pass')");
        if($insert){
            $_SESSION['user'] = $email;
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal daftar, coba lagi!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Sign Up</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:"Nunito",sans-serif}
body{
  background:#f6f6f6;
  display:flex;justify-content:center;align-items:center;height:100vh;
}
.card{
  width:380px;background:#fff;padding:30px;border-radius:18px;
  box-shadow:0 3px 15px rgba(0,0,0,0.08);
}
.card h2{
  font-size:28px;font-weight:800;color:#333;margin-bottom:20px;text-align:center;
}
.input-group{margin-bottom:18px;}
.input-group label{font-weight:600;color:#444;font-size:15px;}
.input-group input{
  width:100%;padding:12px 14px;border-radius:10px;border:2px solid #dcdcdc;
  outline:none;margin-top:6px;font-size:15px;
}
.input-group input:focus{border-color:#5c8df6;}
button{
  width:100%;padding:13px;background:#5c8df6;border:none;color:#fff;
  font-size:16px;font-weight:700;border-radius:10px;cursor:pointer;margin-top:5px;transition:.25s;
}
button:hover{background:#4d78d2;}
.error{
  color:#d64545;font-size:14px;text-align:center;margin-bottom:10px;font-weight:600;
}
.signup-text{margin-top:15px;text-align:center;font-size:14px;}
.signup-text a{
  color:#5c8df6;font-weight:700;text-decoration:none;
}
.signup-text a:hover{text-decoration:underline;}
.back-btn{
  display:block;text-align:center;margin-top:15px;font-size:14px;
  color:#444;text-decoration:none;
}
.back-btn:hover{text-decoration:underline;}
</style>
</head>

<body>

<div class="card">
  <h2>Daftar Akun</h2>

  <?php if(isset($error)): ?>
    <div class="error"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="input-group">
      <label>Nama</label>
      <input type="text" name="nama" required>
    </div>

    <div class="input-group">
      <label>Email</label>
      <input type="email" name="email" required>
    </div>

    <div class="input-group">
      <label>Password</label>
      <input type="password" name="password" required>
    </div>

    <button type="submit" name="signup">Daftar</button>
  </form>

  <div class="signup-text">
    Sudah punya akun? <a href="login.php">Login</a>
  </div>

  <a class="back-btn" href="index.php">← Kembali</a>
</div>

</body>
</html>
