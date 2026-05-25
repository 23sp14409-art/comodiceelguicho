<?php
include("config/conexion.php");
$nombre=$_POST['nombre'];
$precio=$_POST['precio'];
$stock=$_POST['stock'];
$img=$_FILES['imagen']['name'];
$ruta="img/".$img;
move_uploaded_file($_FILES['imagen']['tmp_name'],$ruta);
$conexion->query("INSERT INTO productos(nombre,precio,imagen,stock) VALUES('$nombre','$precio','$ruta','$stock')");
header("Location: productos.php");
?>
