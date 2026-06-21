<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

$data = mysqli_query($koneksi,"SELECT * FROM kelas");

?>

<!DOCTYPE html>

<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelas Saya</title>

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
padding:15px 10px;
margin-bottom:15px;
}

.menu a{
display:block;
padding:12px;
background:white;
margin-bottom:8px;
text-decoration:none;
color:black;
border-radius:3px;
}

.menu a:hover{
background:#f1f1f1;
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

.table-box{
background:white;
padding:20px;
border-radius:5px;
box-shadow:0 2px 5px rgba(0,0,0,.1);
}

table{
width:100%;
border-collapse:collapse;
margin-top:10px;
}

th{
background:#d9d9d9;
padding:12px;
}

td{
padding:12px;
border:1px solid #ccc;
text-align:center;
}

.title{
font-size:22px;
margin-bottom:10px;
}

</style>

</head>
<body>

<div class="sidebar">

<div class="logo">
🎓 Dosen
</div>

<div class="menu">

<a href="dashboard.php">
Dashboard
</a>

<a href="kelassaya.php">
Kelas Saya
</a>

<a href="penilaian.php">
Penilaian
</a>

<a href="#">
Tugas
</a>

<a href="matakuliah.php">
Mata Kuliah
</a>

<a href="../auth/logout.php" class="logout">
Keluar
</a>

</div>

</div>

<div class="main">

<div class="topbar">

<h3>Kelas Saya</h3>

<div>
<?= $_SESSION['nama']; ?>
</div>

</div>

<div class="content">

<div class="table-box">

<div class="title">
Daftar Kelas
</div>

<br>

<a
href="tambah_kelas.php"
style="
background:#2d2f92;
color:white;
padding:10px 15px;
text-decoration:none;
border-radius:4px;
">

+ Tambah Kelas

</a>
<table>

<tr>
<th>No</th>
<th>Nama Kelas</th>
<th>Mata Kuliah</th>
<th>Jumlah Mahasiswa</th>
<th>Aksi</th>
</tr>

<?php

$no = 1;

while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $row['nama_kelas']; ?></td>
<td><?= $row['mata_kuliah']; ?></td>
<td><?= $row['jumlah_mahasiswa']; ?></td>

<td>

<a
href="edit_kelas.php?id=<?= $row['id']; ?>"
style="
background:green;
color:white;
padding:5px 10px;
text-decoration:none;
">

Edit

</a>

<a
href="hapus_kelas.php?id=<?= $row['id']; ?>"
onclick="return confirm('Yakin ingin menghapus kelas ini?')"
style="
background:red;
color:white;
padding:5px 10px;
text-decoration:none;
">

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
