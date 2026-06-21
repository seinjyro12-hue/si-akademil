<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Dosen</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
height:100vh;
display:flex;
}

.left{
width:38%;
background:#8a0062;
display:flex;
justify-content:center;
align-items:center;
}

.left img{
width:120px;
}

.right{
width:62%;
background:#ececec;
display:flex;
justify-content:center;
align-items:center;
}

.login-box{
width:320px;
text-align:center;
}

.icon{
font-size:70px;
color:#666;
}

h2{
color:blue;
margin-bottom:10px;
}

.small{
font-size:12px;
margin-bottom:20px;
}

input{
width:100%;
padding:10px;
margin-bottom:10px;
border:1px solid #aaa;
background:#eef5f7;
}

.btn{
width:120px;
padding:8px;
border:none;
border-radius:20px;
background:red;
color:white;
cursor:pointer;
margin-top:8px;
}

.btn:hover{
opacity:.9;
}

</style>

</head>
<body>

<div class="left">

<img src="../assets/img/logo.png">

</div>

<div class="right">

<div class="login-box">

<div class="icon">👤</div>

<h2>Login Hare</h2>

<div class="small">
Welcome Back You've Been Missed
</div>

<form action="proses_login.php" method="POST">

<input
type="email"
name="email"
placeholder="Email"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button class="btn" type="submit">
LOGIN
</button>

</form>

</div>

</div>

</body>
</html>