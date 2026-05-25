<?php include("config/conexion.php"); ?>
<form method="POST">
Nombre:<input name="nombre"><br>
Email:<input name="email"><br>
Password:<input type="password" name="password"><br>
<button>Registrar</button>
</form>
<?php
if($_POST){
$nombre=$_POST['nombre'];
$email=$_POST['email'];
$pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
$conexion->query("INSERT INTO usuarios(nombre,email,password) VALUES('$nombre','$email','$pass')");
echo "Registrado";
}
?>
