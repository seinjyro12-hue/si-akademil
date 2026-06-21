<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "si_kampus"
);

if(!$koneksi){
    die("Koneksi database gagal: " . mysqli_connect_error());
}