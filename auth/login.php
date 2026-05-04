<?php
session_start();
require '../config/database.php';
require '../models/User.php';
$db = (new Database())->connect();
$userModel = new User($db);
if ($_POST) {
    $user = $userModel->login($_POST['username']);
    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user'] = $user['username'];
        header("Location: ../dashboard.php");
    } else {
        $error = "Login gagal";
    }
}
?>
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">

<div class="container mt-5">
    <h3>Login</h3>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <input class="form-control mb-2" name="username" placeholder="Username">
        <input class="form-control mb-2" type="password" name="password"
            placeholder="Password">
        <button class="btn btn-success">Login</button>
    </form>
    <a href="register.php">Register</a>
</div>