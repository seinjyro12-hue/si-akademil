<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

$data = mysqli_query(
$koneksi,
"SELECT * FROM mata_kuliah ORDER BY id DESC"
);

?>

<!DOCTYPE html>

<html>
<head>
<meta charset="UTF-8">
<title>Mata Kuliah</title>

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

.sidebar{
position:fixed;
left:0;
top:0;
width:220px;
height:100vh;
background:#2d2f92;
padding:10px;
}

.logo{
color:white;
font-size:22px;
font-weight:bold;
padding:15px;
}

.menu a{
display:block;
padding:12px;
background:white;
margin-bottom:8px;
text-decoration:none;
color:black;
}

.logout{
background:red !important;
color:white !important;
text-align:center;
margin-top:25px;
}

.main{
margin-left:220px;
}

.topbar{
height:60px;
background:white;
display:flex;
justify-content:space-between;
align-items:center;
padding:0 20px;
}

.content{
padding:20px;
}

.card{
background:white;
padding:20px;
border-radius:5px;
}

.btn{
background:#2d2f92;
color:white;
padding:10px 15px;
text-decoration:none;
border-radius:4px;
}

table{
width:100%;
margin-top:15px;
border-collapse:collapse;
}

th{
background:#d9d9d9;
padding:10px;
}

td{
padding:10px;
border:1px solid #ccc;
text-align:center;
}

.edit{
background:green;
color:white;
padding:5px 10px;
text-decoration:none;
}

.hapus{
background:red;
color:white;
padding:5px 10px;
text-decoration:none;
}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">
🎓 Dosen
</div>

<div class="menu">

<a href="dashboard.php">Dashboard</a>

<a href="kelassaya.php">Kelas Saya</a>

<a href="penilaian.php">Penilaian</a>

<a href="#">Tugas</a>

<a href="matakuliah.php">Mata Kuliah</a>

<a href="../auth/logout.php" class="logout">
Keluar
</a>

</div>

</div>

<div class="main">

<div class="topbar">

<h3>Data Mata Kuliah</h3>

<div>
<?= $_SESSION['nama']; ?>
</div>

</div>

<div class="content">

<div class="card">

<a
href="tambah_matakuliah.php"
class="btn">

* Tambah Mata Kuliah

</a>

<table>

<tr>

<th>No</th>
<th>Kode MK</th>
<th>Nama Mata Kuliah</th>
<th>SKS</th>
<th>Semester</th>
<th>Dosen</th>
<th>Aksi</th>

</tr>

<?php

$no = 1;

while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['kode_mk']; ?></td>

<td><?= $row['nama_mk']; ?></td>

<td><?= $row['sks']; ?></td>

<td><?= $row['semester']; ?></td>

<td><?= $row['dosen_pengampu']; ?></td>

<td>

<a
class="edit"
href="edit_matakuliah.php?id=<?= $row['id']; ?>">

Edit

</a>

<a
class="hapus"
href="hapus_matakuliah.php?id=<?= $row['id']; ?>">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>
