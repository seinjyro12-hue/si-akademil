<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

if(isset($_POST['simpan'])){

$kode = $_POST['kode_mk'];
$nama = $_POST['nama_mk'];
$sks = $_POST['sks'];
$semester = $_POST['semester'];
$dosen = $_POST['dosen_pengampu'];

mysqli_query(

$koneksi,

"INSERT INTO mata_kuliah
(
kode_mk,
nama_mk,
sks,
semester,
dosen_pengampu
)

VALUES
(
'$kode',
'$nama',
'$sks',
'$semester',
'$dosen'
)"

);

header("Location: matakuliah.php");

}

?>

<!DOCTYPE html>

<html>
<head>
<meta charset="UTF-8">
<title>Tambah Mata Kuliah</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#ececec;
}

.container{
width:600px;
margin:50px auto;
background:white;
padding:30px;
border-radius:5px;
}

h2{
margin-bottom:20px;
}

.form-group{
margin-bottom:15px;
}

label{
display:block;
margin-bottom:5px;
}

input{
width:100%;
padding:10px;
}

.btn{
background:#2d2f92;
color:white;
padding:10px 15px;
border:none;
cursor:pointer;
}

.kembali{
background:red;
color:white;
padding:10px 15px;
text-decoration:none;
margin-left:10px;
}

</style>

</head>

<body>

<div class="container">

<h2>Tambah Mata Kuliah</h2>

<form method="POST">

<div class="form-group">

<label>Kode Mata Kuliah</label>

<input
type="text"
name="kode_mk"
required>

</div>

<div class="form-group">

<label>Nama Mata Kuliah</label>

<input
type="text"
name="nama_mk"
required>

</div>

<div class="form-group">

<label>SKS</label>

<input
type="number"
name="sks"
required>

</div>

<div class="form-group">

<label>Semester</label>

<input
type="number"
name="semester"
required>

</div>

<div class="form-group">

<label>Dosen Pengampu</label>

<input
type="text"
name="dosen_pengampu"
required>

</div>

<button
type="submit"
name="simpan"
class="btn">

Simpan

</button>

<a
href="matakuliah.php"
class="kembali">

Kembali

</a>

</form>

</div>

</body>
</html>
