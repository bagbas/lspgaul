<?php
// Memulai sesi agar data siswa tersimpan selama browser masih aktif.
session_start();
// Menyiapkan data contoh agar halaman langsung memiliki isi saat pertama dibuka.
if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [
        ['nama' => 'Aldi', 'matematika' => 75, 'bahasa' => 89, 'ipa' => 90],
        ['nama' => 'Citra', 'matematika' => 90, 'bahasa' => 78, 'ipa' => 80],
        ['nama' => 'Ani', 'matematika' => 70, 'bahasa' => 68, 'ipa' => 65],
    ];
}
// Menghapus semua data jika pengguna menekan tombol reset.
if (isset($_GET['reset'])) {
    $_SESSION['siswa'] = [];
    header('Location: index.php');
    exit;
}
// Memproses data baru dari formulir.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $matematika = (float) ($_POST['matematika'] ?? 0);
    $bahasa = (float) ($_POST['bahasa'] ?? 0);
    $ipa = (float) ($_POST['ipa'] ?? 0);
    // Memastikan nama terisi dan semua nilai berada pada rentang 0 sampai 100.
    if ($nama !== '' && $matematika >= 0 && $matematika <= 100 && $bahasa >= 0 && $bahasa <= 100 && $ipa >= 0 && $ipa <= 100) {
        $_SESSION['siswa'][] = ['nama' => $nama, 'matematika' => $matematika, 'bahasa' => $bahasa, 'ipa' => $ipa];
    }
    // Mengarahkan kembali ke halaman utama setelah data tersimpan.
    header('Location: index.php');
    exit;
}
// Menyimpan data siswa dari sesi ke variabel yang lebih mudah dibaca.
$siswa = $_SESSION['siswa'];
// Menghitung statistik nilai seluruh siswa.
$semuaNilai = [];
foreach ($siswa as $data) {
    $semuaNilai = array_merge($semuaNilai, [$data['matematika'], $data['bahasa'], $data['ipa']]);
}
// Menentukan nilai tertinggi dan terendah, atau menggunakan nol jika data kosong.
$nilaiTertinggi = $semuaNilai ? max($semuaNilai) : 0;
$nilaiTerendah = $semuaNilai ? min($semuaNilai) : 0;
// Fungsi untuk menghitung rata-rata nilai seorang siswa.
function rataRata(array $data): float {
    return ($data['matematika'] + $data['bahasa'] + $data['ipa']) / 3;
}
// Fungsi untuk menentukan keterangan kelulusan sesuai syarat nilai minimal 70.
function keterangan(float $rataRata): string {
    return $rataRata >= 70 ? 'Lulus' : 'Tidak Lulus';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Menentukan encoding agar teks Bahasa Indonesia tampil dengan benar. -->
    <meta charset="UTF-8">
    <!-- Membuat tampilan menyesuaikan ukuran layar perangkat. -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Menentukan judul halaman pada tab browser. -->
    <title>Pengelolaan Nilai Siswa</title>
    <!-- Memanggil stylesheet halaman. -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Membungkus seluruh aplikasi dalam kartu utama. -->
    <main class="container">
        <!-- Menampilkan identitas aplikasi. -->
        <header class="hero">
            <div class="logo">N</div>
            <div>
                <p class="eyebrow">SMK Negeri 1 Tengaran</p>
                <h1>Aplikasi Pengolahan Nilai Siswa</h1>
                <p class="subtitle">Kelola nilai Matematika, Bahasa, dan IPA dengan mudah.</p>
            </div>
        </header>
        <!-- Menampilkan ringkasan statistik nilai. -->
        <section class="stats">
            <div class="stat-card"><span>Nilai Tertinggi</span><strong><?= number_format($nilaiTertinggi, 0) ?></strong></div>
            <div class="stat-card"><span>Nilai Terendah</span><strong><?= number_format($nilaiTerendah, 0) ?></strong></div>
            <div class="stat-card"><span>Jumlah Siswa</span><strong><?= count($siswa) ?></strong></div>
        </section>
        <!-- Menyediakan formulir untuk menambahkan data siswa. -->
        <section class="panel">
            <div class="section-heading">
                <div><p class="eyebrow">Input data</p><h2>Tambah Nilai Siswa</h2></div>
                <a class="button button-muted" href="?reset=1">Reset Data</a>
            </div>
            <form method="post" class="form-grid">
                <label>Nama Siswa<input type="text" name="nama" placeholder="Contoh: Budi" required></label>
                <label>Nilai Matematika<input type="number" name="matematika" min="0" max="100" required></label>
                <label>Nilai Bahasa<input type="number" name="bahasa" min="0" max="100" required></label>
                <label>Nilai IPA<input type="number" name="ipa" min="0" max="100" required></label>
                <button class="button button-primary" type="submit">+ Tambah Data</button>
            </form>
        </section>
        <!-- Menampilkan daftar nilai seluruh siswa. -->
        <section class="panel">
            <div class="section-heading"><div><p class="eyebrow">Data tersimpan</p><h2>Daftar Nilai Siswa</h2></div></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>No</th><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Total</th><th>Rata-rata</th><th>Keterangan</th><th>Aksi</th></tr></thead>
                    <tbody>
                    <?php if (!$siswa): ?>
                        <tr><td colspan="9" class="empty">Belum ada data siswa.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($siswa as $index => $data): ?>
                        <?php $rata = rataRata($data); ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td class="name"><?= htmlspecialchars($data['nama']) ?></td>
                            <td><?= $data['matematika'] ?></td><td><?= $data['bahasa'] ?></td><td><?= $data['ipa'] ?></td>
                            <td><?= number_format($rata * 3, 0) ?></td><td><?= number_format($rata, 2) ?></td>
                            <td><span class="badge <?= keterangan($rata) === 'Lulus' ? 'pass' : 'fail' ?>"><?= keterangan($rata) ?></span></td>
                            <td><a class="detail-link" href="detail.php?id=<?= $index ?>">Detail →</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="note">Ketentuan: siswa dinyatakan <strong>Lulus</strong> jika rata-rata nilai minimal 70.</p>
        </section>
        <!-- Menampilkan informasi teknologi yang digunakan. -->
        <footer>PHP • HTML • CSS &nbsp;|&nbsp; Sistem Pengelolaan Nilai Siswa</footer>
    </main>
</body>
</html>
