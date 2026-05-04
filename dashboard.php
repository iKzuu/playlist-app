<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
}
?>
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">
<div class="container mt-5">
    <h3>Dashboard</h3>
    <p>Welcome, <?= $_SESSION['user'] ?></p>
    <a href="lagu/index.php" class="btn btn-primary">Kelola Lagu</a>
    <a href="auth/logout.php" class="btn btn-danger">Logout</a>
</div>