<?php
date_default_timezone_set("Asia/Jakarta");
session_start();

$pesan_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama']);
    $no_telp = trim($_POST['no_telp']);

    $jam_sekarang = date('H:i');
    $sesi_pagi = ($jam_sekarang >= '10:00' && $jam_sekarang <= '12:00');
    $sesi_sore = ($jam_sekarang >= '16:00' && $jam_sekarang <= '18:30');

    if (!$sesi_pagi && !$sesi_sore) {
        header('Location: jadwal_kunjungan.php');
        exit;
    }

    $conn = new mysqli('localhost', 'root', '', 'rumah_sakit');
    if ($conn->connect_error) {
        die('Koneksi database gagal: ' . $conn->connect_error);
    }

    $stmtcek = $conn->prepare("SELECT nama_tamu FROM tamu WHERE no_hp = ?");
    $stmtcek->bind_param('s', $no_telp);
    $stmtcek->execute();
    $hasil = $stmtcek->get_result()->fetch_assoc();
    $stmtcek->close();

    if ($hasil) {
        if (strcasecmp($hasil['nama_tamu'], $nama) === 0) {
            $_SESSION['tamu']    = $hasil['nama_tamu'];
            $_SESSION['no_telp'] = $no_telp;
            $conn->close();
            header('Location: cari_pasien.php');
            exit;
        } else {
            $pesan_error = 'Nomor HP sudah terdaftar atas nama lain.';
        }
    } else {
        $stmt = $conn->prepare("INSERT INTO tamu (nama_tamu, no_hp) VALUES (?, ?)");
        $stmt->bind_param('ss', $nama, $no_telp);
        $stmt->execute();
        $stmt->close();

        $_SESSION['tamu']    = $nama;
        $_SESSION['no_telp'] = $no_telp;
        $conn->close();
        header('Location: cari_pasien.php');
        exit;
    }
    $conn->close();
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

    <!-- BAGIAN FORM INPUT (METHOD POST) -->
    <div class="header">
        <p style="font-size:40px"><b>REGISTRASI PENGUNJUNG</b></p>
    </div>
    <div class="main">
        <div class="progress">
            <div class="bar" style="background-color:#0F766E;"> </div>
            <div class="bar"> </div>
            <div class="bar"> </div>
        </div>
    
        <div class="info">
            <table class="table-index">
                <tr style="height: 100px;">
                    <th style="width: 50%; margin: 0 0 0 20px;"><i data-feather="clock" style="margin-right:10px"></i><b> JAM BESUK HARIAN</b></th>
                    <th style="width: 100%; text-align: right; margin-right:40px; padding-right: 60px;"><b>2 Sesi - WIB</b></th>
                </tr>
                <tr style="height:100px;">
                    <td><b>Sesi 1: 10:00-12:00</b></td>
                    <td><b>Sesi 2: 16-00-18:30</b></td>
                </tr>
            </table>
        </div>
        <br>
        <p style="font-size:40px;"><b>Data Diri Tamu</b><p>
        <p style="font-size:30px">Lengkapi data diri Anda sebelum mencari pasien.</p>
        <form action="index.php" method="post">
            <input type="hidden" name="aksi" value="simpan">
                    <label for="nama"><b>Nama Lengkap</b></label>
                    <input class="input-box" type="text" id="nama" name="nama" placeholder="Contoh: Budi Santoso" required>
                <br>
                    <label for="no_telp"><b>Nomor Telpon/WhatsApp</b></label>
                    <input class="input-box" type="text" id="no_telp" name="no_telp" placeholder="Contoh: 081234567890" pattern="^(08|\+628)[0-9]{10,13}" required>
                <br>
                    <input class="input-check" type="checkbox" value="setuju" id="check" required>
                    <label for="check" style="color:#334155; font-size: 30px;"><b>Saya menyatakan berusia diatas 17 tahun</b></label>
                <br>
            <?php if ($pesan_error): ?>
                <p style="color:red; font-size:24px;"><b><?= htmlspecialchars($pesan_error) ?></b></p>
            <?php endif; ?>

            <div class="ketentuan">
                <p style="font-size:30px; color:#0F766E"><b>Ketentuan Kunjungan</b></p>
                - Maksimal 4 pengunjung bersamaan untuk 1 tamu
            </div>
    


            <button type="submit" class="btn-submit">Lanjut Cari Pasien <li data-feather="arrow-right"></li></button> 
        </form>
    </div>

    <script>
        feather.replace()
    </script>
</body>
</html>