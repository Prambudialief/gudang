<?php
include_once __DIR__ . '/../service/connection.php';
session_start();

if($_SESSION['role'] != 'admin'){
    header("Location:../dashboard.php");
    exit;
}

$id = $_GET['id'];

mysqli_query($connection,"
DELETE FROM users WHERE id_user='$id'
");

header("Location:index.php");