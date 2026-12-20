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
            <i class="bulet"data-feather="clock" style="height: 100px; width: 100px; color:#B45309;"></i>
        </div>  
        <p style="background-color:#FEF3C7;height:50px; width: 450px; text-align: center; justify-content: center; color:#B45309; font-size: 30px; padding-top: 20px; border-radius:30px"><b>DI LUAR JAM BESUK</b></p>
        <p style="color:black;font-size: 40px;"><strong>Registrasi Ditutup</strong></p>
        Kunjungan hanya dibuka pada 2 sesi harian berikut

        <table class="sesi">
            <th colspan="2" style="color=:black"><strong>JADWAL BESUK STANDAR RS</strong></th>
            <tr>
                <td colspan="2"><div class="sesi-row"> <p>Sesi 1 (Pagi)</p> <p style="color:#0F766E">10:00 - 12:00 WIB</p></div></td>
            </tr>
            <tr>
                <td colspan="2"><div class="sesi-row"> <p>sesi 2 (siang)</p> <p style="color:#0F766E">16:00 - 18:30 WIB</p></div></td>
            </tr>
            
        </table>
    </div>

    <form action="jadwal_kunjungan.php" method="POST">
        <button type="submit" class="btn-submit">Kembali Ke Halaman Awal</button> 
    </form>
</body>
<script>
    feather.replace()
</script>
</html>