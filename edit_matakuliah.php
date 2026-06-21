<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

$id = $_GET['id'];

$data = mysqli_query(
$koneksi,
"SELECT * FROM mata_kuliah WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$kode = $_POST['kode_mk'];
$nama = $_POST['nama_mk'];
$sks = $_POST['sks'];
$semester = $_POST['semester'];
$dosen = $_POST['dosen_pengampu'];

mysqli_query(

$koneksi,

"UPDATE mata_kuliah SET

kode_mk='$kode',
nama_mk='$nama',
sks='$sks',
semester='$semester',
dosen_pengampu='$dosen'

WHERE id='$id'"

);

header("Location: matakuliah.php");
exit;

}

?>

<!DOCTYPE html>

<html>
<head>
<meta charset="UTF-8">
<title>Edit Mata Kuliah</title>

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

<h2>Edit Mata Kuliah</h2>

<form method="POST">

<div class="form-group">
<label>Kode Mata Kuliah</label>
<input
type="text"
name="kode_mk"
value="<?= $row['kode_mk']; ?>"
required>
</div>

<div class="form-group">
<label>Nama Mata Kuliah</label>
<input
type="text"
name="nama_mk"
value="<?= $row['nama_mk']; ?>"
required>
</div>

<div class="form-group">
<label>SKS</label>
<input
type="number"
name="sks"
value="<?= $row['sks']; ?>"
required>
</div>

<div class="form-group">
<label>Semester</label>
<input
type="number"
name="semester"
value="<?= $row['semester']; ?>"
required>
</div>

<div class="form-group">
<label>Dosen Pengampu</label>
<input
type="text"
name="dosen_pengampu"
value="<?= $row['dosen_pengampu']; ?>"
required>
</div>

<button
type="submit"
name="update"
class="btn">

Update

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
