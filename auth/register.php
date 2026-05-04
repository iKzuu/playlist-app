<?php

require '../config/database.php';
require '../models/User.php';

$db = (new Database())->connect();
$user = new User($db);

if ($_POST) {
    $user->register($_POST["username"], $_POST["password"]);
    header("Location: login.php");
}

?>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css
" rel="stylesheet">
<div class="container mt-5">
    <h3>Register</h3>
    <form method="POST">
        <input class="form-control mb-2" name="username" placeholder="Username">
        <input class="form-control mb-2" type="password" name="password"
            placeholder="Password">
        <button class="btn btn-primary">Register</button>
    </form>
    <a href="login.php">Login</a>
</div>