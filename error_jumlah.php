<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    header('location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title><b>Registrasi Tamu</b></title>
    <script src="https://unpkg.com/feather-icons"></script>
    <link rel="stylesheet" href="style/style_main.css">
</head>
<body>
    <div class="header">
        <p style="font-size:40px"><b>JADWAL KUNJUNGAN</b></p>
    </div>

    <div class="hero">
        <div class="jam">
            <i class="bulet"data-feather="activity" style="height: 100px; width: 100px; color:#B45309;"></i>
        </div>  
        <p style="background-color:#FEF3C7;height:50px; width: 450px; text-align: center; justify-content: center; color:#B45309; font-size: 30px; padding-top: 20px; border-radius:30px"><b>Kuota Kunjungan Penuh!</b></p>
        <p style="color:black;font-size: 40px;"><strong>Registrasi Ditutup</strong></p>
        Batas Pengunjung Aktif Hanya 4 Orang

    <form action="jadwal_kunjungan.php" method="POST">
        <button type="submit" class="btn-submit">Kembali Ke Halaman Awal</button> 
    </form>
</body>
<script>
    feather.replace()
</script>
</html>