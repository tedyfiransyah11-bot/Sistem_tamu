<?php
session_start();

if (isset($_SESSION['satpam'])){
  header('location: satpam_dashboard.php');
}

$conn = new mysqli('localhost', 'root', '', 'rumah_sakit');
if ($conn->connect_error){
  die("Koneksi gagal: ".  $conn->connect_error);
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $sql = "
  SELECT * FROM satpam
  WHERE username = ? AND password = ?
  ";
  $stmt = $conn->prepare($sql);
  if ($stmt){
    $stmt->bind_param('ss', $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0){
      $row = $result->fetch_assoc();
      if ($username == $row['username'] && $password == $row['password']){
        $_SESSION = $row['nama_satpam'];
        header("location: satpam_dashboard.php");
        exit;
      }
    }
  }
}


?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Satpam</title>
  <link rel="stylesheet" href="style/style_satpam.css">
</head>
<body>
  <header class="topbar">
    <h1 class="brand">SISTEM MONITORING KUNJUNGAN RS</h1>
    <span class="topbar-info">Portal Satpam</span>
  </header>

  <main class="login-wrapper">
    <section class="login-card">
      <h2>LOGIN SATPAM</h2>
      <p class="subtitle">Masuk menggunakan akun Satpam yang terdaftar</p>

      <form action="satpam_index.php" method="post">
        <input type="hidden" name="kirim" value="kirim" >
        <div class="field">
          <label for="username">Username *</label>
          <input type="text" id="username" name="username" placeholder="Masukkan username" required>
        </div>
        <div class="field">
          <label for="password">Password *</label>
          <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>
        <button type="submit" class="btn btn-block">Masuk</button>
      </form>
    </section>
  </main>
</body>
</html>
