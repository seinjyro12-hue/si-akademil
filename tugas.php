<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

$data = mysqli_query(
$koneksi,
"SELECT * FROM tugas ORDER BY id DESC"
);

?>

<!DOCTYPE html>

<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tugas</title>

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

.card{
background:white;
padding:20px;
border-radius:5px;
box-shadow:0 2px 5px rgba(0,0,0,.1);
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
border-radius:3px;
}

.hapus{
background:red;
color:white;
padding:5px 10px;
text-decoration:none;
border-radius:3px;
}

.status-aktif{
background:#00ff00;
font-weight:bold;
}

.status-selesai{
background:#2196f3;
color:white;
font-weight:bold;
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

<a href="tugas.php">Tugas</a>

<a href="matakuliah.php">Mata Kuliah</a>

<a href="../auth/logout.php" class="logout">
Keluar
</a>

</div>

</div>

<div class="main">

<div class="topbar">

<h3>Data Tugas</h3>

<div>
<?= $_SESSION['nama']; ?>
</div>

</div>

<div class="content">

<div class="card">

<a
href="tambah_tugas.php"
class="btn">

* Tambah Tugas

</a>

<table>

<tr>

<th>No</th>
<th>Judul Tugas</th>
<th>Mata Kuliah</th>
<th>Deadline</th>
<th>Status</th>
<th>Aksi</th>

</tr>

<?php

$no = 1;

while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $row['judul_tugas']; ?></td>

<td><?= $row['mata_kuliah']; ?></td>

<td><?= $row['deadline']; ?></td>

<td class="<?= ($row['status']=='Aktif') ? 'status-aktif' : 'status-selesai'; ?>">

<?= $row['status']; ?>

</td>

<td>

<a
class="edit"
href="edit_tugas.php?id=<?= $row['id']; ?>">

Edit

</a>

<a
class="hapus"
href="hapus_tugas.php?id=<?= $row['id']; ?>"
onclick="return confirm('Yakin ingin menghapus tugas ini?')">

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
