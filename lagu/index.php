<?php
session_start();
require '../config/database.php';
require '../models/Lagu.php';
$db = (new Database())->connect();
$lagu = new Lagu($db);
$limit = 5;
$page = $_GET['page'] ?? 1;
$offset = ($page - 1) * $limit;
$sort = $_GET['sort'] ?? 'judul';
$data = $lagu->getAll($limit, $offset, $sort);
$total = $lagu->count();
$totalPages = ceil($total / $limit);
?>
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">
<div class="container mt-5">
    <h3>Data Lagu</h3>
    <a href="tambah.php" class="btn btn-success mb-2">Tambah</a>
    <div>
        Sort:
        <a href="?sort=judul">Judul</a> |
        <a href="?sort=artist">Artist</a> |
        <a href="?sort=durasi">Durasi</a>
    </div>
    <table class="table table-bordered mt-2">
        <tr>
            <th>Judul</th>
            <th>Artist</th>
            <th>Durasi</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = $data->fetch_assoc()): ?>
            <tr>
                <td><?= $row['judul'] ?></td>
                <td><?= $row['artist'] ?></td>
                <td><?= $row['durasi'] ?></td>
                <td>
                    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>&sort=<?= $sort ?>" class="btn btn-outline-primary
btn-sm"><?= $i ?></a>
    <?php endfor; ?>

    <br><br>
    <a href="../dashboard.php">Kembali</a>
</div>