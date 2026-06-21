<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>

<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Dosen</title>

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
margin-bottom:10px;
}

.menu a{
display:block;
padding:12px;
background:white;
color:black;
text-decoration:none;
margin-bottom:8px;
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

.cards{
display:flex;
gap:15px;
margin-bottom:20px;
}

.card{
background:white;
padding:15px;
width:180px;
border-radius:5px;
box-shadow:0 2px 5px rgba(0,0,0,.1);
}

.card h4{
font-size:13px;
margin-bottom:5px;
}

.card p{
font-size:18px;
font-weight:bold;
}

.table-box{
background:white;
padding:15px;
border-radius:5px;
}

table{
width:100%;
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

.status{
background:#00ff00;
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

<a href="dashboard.php">
Dashboard
</a>

<a href="kelassaya.php">
Kelas Saya
</a>

<a href="penilaian.php">
Penilaian
</a>

<a href="tugas.php">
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

<div>
SELAMAT DATANG, <?= $_SESSION['nama']; ?>
</div>

<div>
🔔 👤
</div>

</div>

<div class="content">

<div class="cards">

<div class="card">
<h4>Total Mahasiswa</h4>
<p>100</p>
</div>

<div class="card">
<h4>Rata-rata Nilai</h4>
<p>80.8</p>
</div>

<div class="card">
<h4>Kelulusan</h4>
<p>75%</p>
</div>

</div>

<div class="table-box">

<h3>Nilai Mahasiswa</h3>

<br>

<table>

<tr>
<th>NIM</th>
<th>Nama</th>
<th>Tugas</th>
<th>UTS</th>
<th>UAS</th>
<th>Praktek</th>
<th>Sikap</th>
<th>Nilai Akhir</th>
<th>Status</th>
</tr>

<tr>
<td>001</td>
<td>Ramzi</td>
<td>78</td>
<td>87</td>
<td>85</td>
<td>87</td>
<td>91</td>
<td>88</td>
<td class="status">Aktif</td>
</tr>

</table>

</div>

</div>

</div>

</body>
</html>
