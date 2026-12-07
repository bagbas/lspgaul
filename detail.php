<?php
// Memulai sesi untuk membaca data siswa yang tersimpan di halaman utama.
session_start();
// Mengambil nomor siswa dari alamat URL dengan nilai awal nol.
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
// Mengambil data siswa dari sesi atau membuat nilai kosong jika data tidak ditemukan.
$siswa = $_SESSION['siswa'] ?? [];
$data = ($id !== false && $id !== null && isset($siswa[$id])) ? $siswa[$id] : null;
// Menghitung statistik siswa yang dipilih jika datanya tersedia.
$total = $data ? $data['matematika'] + $data['bahasa'] + $data['ipa'] : 0;
$rata = $data ? $total / 3 : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Menentukan encoding halaman. -->
    <meta charset="UTF-8">
    <!-- Membuat halaman responsif. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Menentukan judul halaman detail. -->
    <title>Detail Nilai Siswa</title>
    <!-- Memanggil stylesheet yang sama dengan halaman utama. -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Membungkus halaman detail dalam kartu utama. -->
    <main class="container detail-page">
        <!-- Menampilkan judul halaman detail. -->
        <header class="hero compact"><div class="logo">N</div><div><p class="eyebrow">Informasi lengkap</p><h1>Detail Nilai Siswa</h1></div></header>
        <?php if ($data): ?>
            <!-- Menampilkan identitas dan ringkasan siswa. -->
            <section class="profile-card"><div><span class="eyebrow">Nama siswa</span><h2><?= htmlspecialchars($data['nama']) ?></h2></div><span class="badge <?= $rata >= 70 ? 'pass' : 'fail' ?>"><?= $rata >= 70 ? 'Lulus' : 'Tidak Lulus' ?></span></section>
            <!-- Menampilkan rincian nilai siswa. -->
            <section class="panel">
                <div class="table-wrap"><table><thead><tr><th>Mata Pelajaran</th><th>Nilai</th></tr></thead><tbody>
                    <tr><td>Matematika</td><td><?= $data['matematika'] ?></td></tr>
                    <tr><td>Bahasa</td><td><?= $data['bahasa'] ?></td></tr>
                    <tr><td>IPA</td><td><?= $data['ipa'] ?></td></tr>
                    <tr class="total-row"><td>Total Nilai</td><td><?= number_format($total, 0) ?></td></tr>
                    <tr class="total-row"><td>Rata-rata</td><td><?= number_format($rata, 2) ?></td></tr>
                </tbody></table></div>
            </section>
        <?php else: ?>
            <!-- Menampilkan pesan jika data tidak ditemukan. -->
            <section class="panel empty">Data siswa tidak ditemukan.</section>
        <?php endif; ?>
        <!-- Menyediakan tautan kembali ke daftar nilai. -->
        <a class="button button-primary" href="index.php">← Kembali ke Daftar</a>
    </main>
</body>
</html>
