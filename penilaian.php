<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../auth/login.php");
    exit;
}

include '../config/database.php';

if(isset($_POST['simpan'])){

$id = $_POST['id'];

$tugas = $_POST['tugas'];
$uts = $_POST['uts'];
$uas = $_POST['uas'];
$praktek = $_POST['praktek'];
$sikap = $_POST['sikap'];

$nilai_akhir =
($tugas + $uts + $uas + $praktek + $sikap) / 5;

$status =
($nilai_akhir >= 75)
? 'Aktif'
: 'Tidak Aktif';

mysqli_query(

$koneksi,

"UPDATE nilai SET

tugas='$tugas',
uts='$uts',
uas='$uas',
praktek='$praktek',
sikap='$sikap',
nilai_akhir='$nilai_akhir',
status='$status'

WHERE id='$id'"

);

}

$query = mysqli_query($koneksi,"
SELECT
nilai.*,
mahasiswa.nama,
mahasiswa.nim

FROM nilai

LEFT JOIN mahasiswa
ON nilai.mahasiswa_id = mahasiswa.id
");

?>

<!DOCTYPE html>

<html>
<head>
<meta charset="UTF-8">
<title>Penilaian</title>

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

.table-box{
background:white;
padding:20px;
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

input[type=number]{
width:60px;
padding:5px;
}

.btn{
background:#2d2f92;
color:white;
border:none;
padding:5px 10px;
cursor:pointer;
}

.status-aktif{
background:#00ff00;
font-weight:bold;
}

.status-nonaktif{
background:red;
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

<h3>Penilaian Mahasiswa</h3>

<div>
<?= $_SESSION['nama']; ?>
</div>

</div>

<div class="content">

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
<th>Aksi</th>

</tr>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<form method="POST">

<tr>

<td>
<?= $row['nim']; ?>
</td>

<td>
<?= $row['nama']; ?>
</td>

<td>
<input type="number" name="tugas"
value="<?= $row['tugas']; ?>">
</td>

<td>
<input type="number" name="uts"
value="<?= $row['uts']; ?>">
</td>

<td>
<input type="number" name="uas"
value="<?= $row['uas']; ?>">
</td>

<td>
<input type="number" name="praktek"
value="<?= $row['praktek']; ?>">
</td>

<td>
<input type="number" name="sikap"
value="<?= $row['sikap']; ?>">
</td>

<td>
<?= $row['nilai_akhir']; ?>
</td>

<td class="<?= ($row['status']=='Aktif') ? 'status-aktif' : 'status-nonaktif'; ?>">
<?= $row['status']; ?>
</td>

<td>

<input
type="hidden"
name="id"
value="<?= $row['id']; ?>">

<button
type="submit"
name="simpan"
class="btn">

💾 Simpan

</button>

</td>

</tr>

</form>

<?php } ?>

</table>

</div>

</div>

</div>

</body>
</html>
