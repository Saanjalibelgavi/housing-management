<?php
include("../config/db.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit;
}

$role = $_SESSION['user']['role'];
$uri = $_SERVER['REQUEST_URI'];

if (str_contains($uri, '/admin/') && $role !== 'admin') exit("Access Denied");
if (str_contains($uri, '/operator/') && $role !== 'operator') exit("Access Denied");
if (str_contains($uri, '/user/') && $role !== 'user') exit("Access Denied");
