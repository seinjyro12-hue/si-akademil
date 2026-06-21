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
"SELECT * FROM tugas WHERE id='$id'"
);

$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$judul = $_POST['judul_tugas'];
$mk = $_POST['mata_kuliah'];
$deadline = $_POST['deadline'];
$status = $_POST['status'];

mysqli_query(

$koneksi,

"UPDATE tugas SET

judul_tugas='$judul',
mata_kuliah='$mk',
deadline='$deadline',
status='$status'

WHERE id='$id'"

);

header("Location: tugas.php");
exit;

}

?>

<!DOCTYPE html>

<html>
<head>
<meta charset="UTF-8">
<title>Edit Tugas</title>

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

input,select{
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

<h2>Edit Tugas</h2>

<form method="POST">

<div class="form-group">
<label>Judul Tugas</label>
<input type="text" name="judul_tugas" value="<?= $row['judul_tugas']; ?>" required>
</div>

<div class="form-group">
<label>Mata Kuliah</label>
<input type="text" name="mata_kuliah" value="<?= $row['mata_kuliah']; ?>" required>
</div>

<div class="form-group">
<label>Deadline</label>
<input type="date" name="deadline" value="<?= $row['deadline']; ?>" required>
</div>

<div class="form-group">
<label>Status</label>

<select name="status">

<option value="Aktif">Aktif</option>
<option value="Selesai">Selesai</option>

</select>

</div>

<button type="submit" name="update" class="btn">
Update
</button>

<a href="tugas.php" class="kembali">
Kembali
</a>

</form>

</div>

</body>
</html>

