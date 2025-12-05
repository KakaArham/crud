<?php
usleep(500000); // 500ms
require '../functions.php';

$keyword = $_GET['keyword'];

$query = "SELECT * FROM mahasiswa 
                WHERE
                nama LIKE '%$keyword%' OR
                nrp LIKE '%$keyword%' OR
                email LIKE '%$keyword%' OR
                jurusan LIKE '%$keyword%'";
$mahasiswa = query($query);
?>
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>No.</th>
        <th>Aksi</th>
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
        $i = 1;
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