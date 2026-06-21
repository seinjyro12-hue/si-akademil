<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

$id = $_GET['id'];

mysqli_query(
$koneksi,
"DELETE FROM mata_kuliah WHERE id='$id'"
);

header("Location: matakuliah.php");
exit;

?>
