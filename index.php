<?php

declare(strict_types=1);

require_once 'peserta.php';

// Helper untuk escaping HTML saat ditampilkan di view (seperti {{ }} di Laravel Blade)
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$pesan = '';
$tipeAlert = '';
$dataPeserta = null;

$nama = '';
$sekolah = '';
$jurusan = '';
$email = '';

// Memeriksa apakah form dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $sekolah = trim($_POST['sekolah'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nama === '' || $sekolah === '' || $jurusan === '' || $email === '') {
        $pesan = 'Error: Semua field wajib diisi!';
        $tipeAlert = 'error';
    } else {
        // Instansiasi object dari Class Peserta
        $dataPeserta = new Peserta($nama, $sekolah, $jurusan, $email);

        if ($dataPeserta->isEmailValid()) {
            $pesan = 'Data peserta berhasil diproses dan format email valid!';
            $tipeAlert = 'success';
        } else {
            $pesan = 'Peringatan: Data peserta diproses, tetapi format email tidak valid!';
            $tipeAlert = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Peserta PKL - PHP OOP</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f1f5f9; }
        .card { background: white; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 0.85em; font-weight: bold; }
        .badge-valid { background: #dcfce7; color: #166534; }
        .badge-invalid { background: #fee2e2; color: #991b1b; }
        input, button { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; }
        button { background: #0a3981; color: white; border: none; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Input Peserta PKL CTI (PHP Backend)</h2>

        <?php if ($pesan !== ''): ?>
            <div class="alert <?= e($tipeAlert) ?>">
                <?= e($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="nama">Nama Lengkap:</label>
            <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" required>

            <label for="sekolah">Asal Sekolah:</label>
            <input type="text" id="sekolah" name="sekolah" value="<?= e($sekolah) ?>" required>

            <label for="jurusan">Jurusan:</label>
            <input type="text" id="jurusan" name="jurusan" value="<?= e($jurusan) ?>" required>

            <!-- Menggunakan type="text" sementara agar email tidak valid bisa diuji langsung ke PHP -->
            <label for="email">Email:</label>
            <input type="text" id="email" name="email" placeholder="contoh@email.com" value="<?= e($email) ?>" required>

            <button type="submit">Kirim ke Server PHP</button>
        </form>

        <?php if ($dataPeserta !== null): ?>
            <hr style="margin: 20px 0;">
            <h3>Data Hasil Proses OOP:</h3>
            <p><strong>Nama:</strong> <?= e($dataPeserta->getNama()) ?></p>
            <p><strong>Sekolah:</strong> <?= e($dataPeserta->getSekolah()) ?></p>
            <p><strong>Jurusan:</strong> <?= e($dataPeserta->getJurusan()) ?></p>
            <p>
                <strong>Email:</strong> <?= e($dataPeserta->getEmail()) ?>
                <?php if ($dataPeserta->isEmailValid()): ?>
                    <span class="badge badge-valid">Valid</span>
                <?php else: ?>
                    <span class="badge badge-invalid">Tidak Valid</span>
                <?php endif; ?>
            </p>
            <p><strong>Status PKL:</strong> <?= e($dataPeserta->getStatus()) ?></p>
            <p><strong>Ringkasan:</strong> <?= e($dataPeserta->getBiodataLengkap()) ?></p>
        <?php endif; ?>
    </div>
</body>
</html>