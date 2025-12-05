<?php
session_start();
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}

require 'functions.php';

// --- Konfigurasi Pagination ---
$jumlahDataPerHalaman = 5;
$jumlahData = count(query("SELECT * FROM mahasiswa"));
$jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
$halamanAktif = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
$awalData = ($halamanAktif - 1) * $jumlahDataPerHalaman;

// --- Pencarian ---
$keyword = $_GET["keyword"] ?? '';
if ($keyword !== '') {
    $mahasiswa = cari($keyword); // fungsi cari harus SELECT tanpa limit
} else {
    $mahasiswa = query("SELECT * FROM mahasiswa LIMIT $awalData, $jumlahDataPerHalaman");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <script src="js/jquery-3.7.1.min.js"></script>
    <script src="js/script.js"></script>
</head>

<body>
    <div class="container">
        <div class="top-bar">
            <a href="logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

        <h1>Daftar Mahasiswa</h1>

        <div class="header-bar">
            <form action="" method="GET" class="search-form">
                <input
                    type="text"
                    name="keyword"
                    placeholder="Masukkan keyword pencarian..."
                    autocomplete="off" id="keyword"
                    value="<?= htmlspecialchars($keyword); ?>">
                <button type="submit" name="cari" id="tombol-cari">Cari!</button>

                <img src="image/Loading_icon.gif" class="loader" alt="loading...">
            </form>


            <a href="tambah.php" class="btn-tambah">Tambah Data Mahasiswa</a>
        </div>
    </div>

    <div id="container">
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>No.</th>
                <th class="aksi">Aksi</th>
                <th>Gambar</th>
                <th>NRP</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Jurusan</th>
            </tr>

            <?php if (empty($mahasiswa)) : ?>
                <tr>
                    <td colspan="7" style="text-align:center; color:red;">Data tidak ditemukan</td>
                </tr>
            <?php else : ?>
                <?php
                $i = 1 + $awalData;
                foreach ($mahasiswa as $row) :
                ?>
                    <tr>
                        <td><?= $i++; ?></td>
                        <td class="aksi">
                            <a href="ubah.php?id=<?= $row['id']; ?>" class="btn-edit" title="Ubah">
                                <i class="fas fa-pen"></i>
                            </a>
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-delete" title="Hapus" onclick="return confirm('Yakin ingin menghapus?');">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                        <td>
                            <?php if (!empty($row['gambar'])): ?>
                                <img src="image/<?= htmlspecialchars($row['gambar']); ?>" width="70" alt="Foto Mahasiswa">
                            <?php else: ?>
                                <span style="color: gray;">[No Image]</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['nrp']); ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['email']); ?></td>
                        <td><?= htmlspecialchars($row['jurusan']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($keyword === '' && $jumlahHalaman > 1): ?>
        <div class="pagination">
            <?php if ($halamanAktif > 1): ?>
                <a href="?page=<?= $halamanAktif - 1; ?>">&laquo;</a>
            <?php endif; ?>

            <?php for ($j = 1; $j <= $jumlahHalaman; $j++): ?>
                <?php if ($j == $halamanAktif): ?>
                    <strong><?= $j; ?></strong>
                <?php else: ?>
                    <a href="?page=<?= $j; ?>"><?= $j; ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($halamanAktif < $jumlahHalaman): ?>
                <a href="?page=<?= $halamanAktif + 1; ?>">&raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Script dipindah ke bawah -->

</body>

</html>