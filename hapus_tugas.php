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
"DELETE FROM tugas WHERE id='$id'"
);

header("Location: tugas.php");
exit;

?>
