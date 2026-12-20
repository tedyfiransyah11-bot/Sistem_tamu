<?php
session_start();

if (!isset($_SESSION['id_inap']) || !isset($_SESSION['tamu'])) {
    header("Location: cari_pasien.php");
    exit;
}

$host = 'localhost';
$user = 'tamu';
$pass = '';
$db = 'rumah_sakit';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$id_inap = (int) $_SESSION['id_inap'];
$data_kamar = '';
if ($id_inap){
    $tamu = $_SESSION['tamu'] ?? '-';
    $sql = "SELECT ri.id_inap, 
                p.nama_pasien, p.tanggal_lahir,
                k.nomor_kamar, k.nama_ruangan, k.lantai, k.nama_ruangan
            FROM rawat_inap ri
            INNER JOIN pasien p ON ri.id_pasien = p.id_pasien
            LEFT JOIN kamar k ON ri.id_kamar = k.id_kamar
            WHERE ri.id_inap = $id_inap;";

    $result = $conn->query($sql);
    $data_kamar = $result->fetch_assoc();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Bukti Registrasi</title>
    <link rel="stylesheet" href="style/style_main.css">
</head>
<body>
    <div class="header">
        <p style="font-size: 40px;"><b>BUKTI REGISTRASI</b></p>
    </div>

    <div class="progress" style="margin-top:200px;">
        <div class="bar" style="background-color:#0F766E; width: 100%;"></div>
    </div>

    <div class="hero-registrasi">
        <div class="registrasi-header">
            <div class="li-atas">
                <b><li style="margin-left:55px">KUNJUNGAN AKTIF</li></b>
            </div>
            <H2 style="color:black;">Kamar <?= htmlspecialchars($data_kamar['nomor_kamar'] ?? '-') ?></H2>
            <?= htmlspecialchars($data_kamar['lantai'] ?? '-')?> - <?= htmlspecialchars($data_kamar['nama_ruangan'] ?? '-') ?>
            <p>- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - -</p>
        </div>
        <?php if (!$data_kamar == ''): ?>
            <table class="table-info">
                <th>REGISTRASI BERHASIL</th>
            </table>
            <tr>
                <td>
                    <p><strong>Pengunjung</strong> <?= htmlspecialchars($_SESSION['tamu'] ?? '-') ?></p>
                </td>
            </tr>
            <p><strong>Nama Pasien</strong> <?= htmlspecialchars($data_kamar['nama_pasien'] ?? '-') ?></p>
            <p><strong>Tanggal Lahir</strong> <?= htmlspecialchars($data_kamar['tanggal_lahir'] ?? '-') ?></p>
            <p><strong>Lantai</strong> <?= htmlspecialchars($data_kamar['lantai'] ?? '-') ?></p>
        <?php else: ?>
            <p>Data rawat inap tidak ditemukan atau sudah selesai.</p>
        <?php endif; ?>

        <a href="index.php">Kembali</a>
    </div>
</body>
</html>