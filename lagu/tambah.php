<?php
require '../config/database.php';
require '../models/Lagu.php';
$db = (new Database())->connect();
$lagu = new Lagu($db);
if ($_POST) {
    $lagu->create($_POST['judul'], $_POST['artist'], $_POST['durasi']);
    header("Location: index.php");
}
?>
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">
<div class="container mt-5">
    <h3>Tambah Lagu</h3>
    <form method="POST">
        <input class="form-control mb-2" name="judul" placeholder="Judul">
        <input class="form-control mb-2" name="artist" placeholder="Artist">
        <input class="form-control mb-2" type="number" name="durasi" placeholder="Durasi">
        <button class="btn btn-primary">Simpan</button>
    </form>
    <a href="index.php">Kembali</a>
</div>