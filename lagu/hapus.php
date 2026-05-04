<?php
require '../config/database.php';
require '../models/Lagu.php';
$db = (new Database())->connect();
$lagu = new Lagu($db);
$lagu->delete($_GET['id']);
header("Location: index.php");