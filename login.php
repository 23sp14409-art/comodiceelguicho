<?php
session_start();
include("config/conexion.php");
if($_POST){
$email=$_POST['email'];
$pass=$_POST['password'];
$res=$conexion->query("SELECT * FROM usuarios WHERE email='$email'");
$user=$res->fetch_assoc();
if($user && password_verify($pass,$user['password'])){
$_SESSION['usuario']=$user['nombre'];
header("Location: dashboard.php");
}else{ echo "Error login"; }
}
?>
<form method="POST">
Email:<input name="email"><br>
Password:<input type="password" name="password"><br>
<button>Entrar</button>
</form>
