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
"SELECT * FROM kelas WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$nama_kelas = $_POST['nama_kelas'];
$mata_kuliah = $_POST['mata_kuliah'];
$jumlah_mahasiswa = $_POST['jumlah_mahasiswa'];

mysqli_query(

$koneksi,

"UPDATE kelas SET

nama_kelas='$nama_kelas',
mata_kuliah='$mata_kuliah',
jumlah_mahasiswa='$jumlah_mahasiswa'

WHERE id='$id'"

);

header("Location: kelassaya.php");
exit;

}

?>

<!DOCTYPE html>

<html>
<head>
<meta charset="UTF-8">
<title>Edit Kelas</title>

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
box-shadow:0 2px 5px rgba(0,0,0,.1);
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

<h2>Edit Kelas</h2>

<form method="POST">

<div class="form-group">

<label>Nama Kelas</label>

<input
type="text"
name="nama_kelas"
value="<?= $row['nama_kelas']; ?>"
required>

</div>

<div class="form-group">

<label>Mata Kuliah</label>

<input
type="text"
name="mata_kuliah"
value="<?= $row['mata_kuliah']; ?>"
required>

</div>

<div class="form-group">

<label>Jumlah Mahasiswa</label>

<input
type="number"
name="jumlah_mahasiswa"
value="<?= $row['jumlah_mahasiswa']; ?>"
required>

</div>

<button
type="submit"
name="update"
class="btn">

Update

</button>

<a
href="kelassaya.php"
class="kembali">

Kembali

</a>

</form>

</div>

</body>
</html>
