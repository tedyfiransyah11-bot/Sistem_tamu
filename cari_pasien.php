<?php
date_default_timezone_set('Asia/Jakarta');
session_start();

$jam_sekarang = date('H:i');

$sesi_pagi = ($jam_sekarang >= '10:00' && $jam_sekarang <= '14:00');
$sesi_sore = ($jam_sekarang >= '16:00' && $jam_sekarang <= '20:30');
$buka_kunjungan = ($sesi_pagi || $sesi_sore);

if (!$buka_kunjungan) {
    header("Location: jadwal_kunjungan.php");
    exit;
}

if (!isset($_SESSION['tamu'])) {
    header('Location: index.php');
    exit;
}

$batas_kunjungan = 4;
$pesan_error = '';

$host = 'localhost';
$user = 'tamu';
$pass = '';
$db = 'rumah_sakit';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

$nama = trim($_GET['name'] ?? '');
$tanggal_raw = trim($_GET['tanggal'] ?? '');
$nama_tamu = $_SESSION['tamu'];
$no_telp = $_SESSION['no_telp'] ?? '';

if (isset($_GET['cari'])) {
    $dt = DateTime::createFromFormat('Y-m-d', $tanggal_raw);
    $tanggal_valid = ($dt && $dt->format('Y-m-d') === $tanggal_raw) ? $dt->format('Y-m-d') : '';

    $sql = "SELECT ri.id_inap, ri.kunjungan_aktif, ri.sisa_kuota,
                   p.nama_pasien, p.tanggal_lahir, p.id_pasien
            FROM rawat_inap ri
            INNER JOIN pasien p ON ri.id_pasien = p.id_pasien
            WHERE p.nama_pasien = ? AND p.tanggal_lahir = ?
            ORDER BY ri.id_inap DESC
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ss", $nama, $tanggal_valid);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $id_inap = (int) $row['id_inap'];
            $id_pasien = (int) $row['id_pasien'];
            $kunjungan_aktif = (int) ($row['kunjungan_aktif'] ?? 0);

            $_SESSION['id_inap'] = $id_inap;
            $_SESSION['nama_pasien'] = $row['nama_pasien'];
            $_SESSION['tanggal_lahir'] = $row['tanggal_lahir'];

            $stmt->close();
            $conn->close();

            if ($kunjungan_aktif >= $batas_kunjungan) {
                header("Location: error_jumlah.php");
                exit;
            }

            $sqlkamar = 'select kategori
            from kamar k
            where id_pasien=?';
            $stmtkamar = $conn->prepare($sql_kamar);
            $stmtkamar->bind_param('i', $id_pasien);
            $res_kamar = $stmtkamar->get_result();
            if ($res_kamar == 'Reguler'){
                $stmtTamu = $conn->prepare("
                    SELECT id_tamu
                    FROM tamu
                    WHERE nama_tamu = ? AND no_hp = ?
                    ORDER BY id_tamu DESC
                    LIMIT 1
                ");
                if (!$stmtTamu) {
                    die("Prepare failed: " . $conn->error);
                }
                $stmtTamu->bind_param("ss", $nama_tamu, $no_telp);
                $stmtTamu->execute();
                $resTamu = $stmtTamu->get_result();

                if ($resTamu && $resTamu->num_rows > 0) {
                    $tamuRow = $resTamu->fetch_assoc();
                    $id_tamu = (int) $tamuRow['id_tamu'];

                    $stmtAktif = $conn->prepare("
                        SELECT k.id_kunjungan
                        FROM kunjungan k
                        INNER JOIN tamu t ON k.id_tamu = t.id_tamu
                        WHERE t.nama_tamu = ? AND t.no_hp = ? AND k.status = 'aktif'
                        LIMIT 1
                    ");
                    if (!$stmtAktif) {
                        die("Prepare failed: " . $conn->error);
                    }
                    $stmtAktif->bind_param("ss", $nama_tamu, $no_telp);
                    $stmtAktif->execute();
                    $resAktif = $stmtAktif->get_result();

                    if ($resAktif && $resAktif->num_rows > 0) {
                        $pesan_error = "Anda masih memiliki kunjungan dengan status aktif.";
                        $stmtAktif->close();
                        $stmtTamu->close();
                        $conn->close();
                    } else {
                        $stmtAktif->close();

                        $stmtInsert = $conn->prepare("INSERT INTO kunjungan (id_tamu, id_pasien) VALUES (?, ?)");
                        if ($stmtInsert) {
                            $stmtInsert->bind_param("ii", $id_tamu, $id_pasien);
                            $stmtInsert->execute();
                            $stmtInsert->close();
                        }

                        $kunjungan_aktif_baru = $kunjungan_aktif + 1;
                        $sisa_kuota_baru = $batas_kunjungan - $kunjungan_aktif_baru;
                        if ($sisa_kuota_baru < 0) {
                            $sisa_kuota_baru = 0;
                        }

                        $stmtUpdate = $conn->prepare("
                            UPDATE rawat_inap
                            SET kunjungan_aktif = ?, sisa_kuota = ?
                            WHERE id_inap = ?
                        ");
                        if ($stmtUpdate) {
                            $stmtUpdate->bind_param("iii", $kunjungan_aktif_baru, $sisa_kuota_baru, $id_inap);
                            $stmtUpdate->execute();
                            $stmtUpdate->close();
                        }

                        $stmtTamu->close();
                        $conn->close();

                        header("Location: info.php");
                        exit;
                    }
                } else {
                    $pesan_error = "Data tamu tidak ditemukan.";
                    $stmtTamu->close();
                    $conn->close();
                }
            }else{
                $pesan_error = 'Kamar Tidak Menerima Tamu!';
                $stmtkamar->close();
                $conn->close();
            }
            } else {
                $pesan_error = "Data Pasien Tidak Ditemukan";
                $stmt->close();
                $conn->close();
            }
        }   
            
} else {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Document</title>
    <link rel="stylesheet" href="style/style_main.css">
</head>
<body>
    <div class="header">
        <p style="font-size: 40px"><b>PENCARIAN PASIEN</b></p>
    </div>
    <div class="main">
        <div class="progress">
            <div class="bar"></div>
            <div class="bar" style="background-color:#0F766E;"></div>
            <div class="bar"></div>
        </div>
        <form action="cari_pasien.php" method="get">
            <label for="name">Nama Pasien</label><br>
            <input class="input-box" type="text" id="name" name="name" value="<?= htmlspecialchars($_GET['name'] ?? '') ?>" placeholder="Contoh: Siti Aminah" required><br>

            <label for="tanggal">Masukkan Tanggal Lahir</label><br>
            <input class="input-box" type="date" name="tanggal" id="tanggal" value="<?= htmlspecialchars($_GET['tanggal'] ?? '') ?>" required><br>

            <?php if ($pesan_error !== ''): ?>
                <p style="color: #b91c1c;"><?= htmlspecialchars($pesan_error) ?></p>
            <?php endif; ?>

            <button type="submit" name="cari" value="1">Konfirmasi Pencarian</button>
        </form>
    </div>
</body>
</html>