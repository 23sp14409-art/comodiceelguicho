<?php
$conexion = new mysqli("localhost","root","","comodiceelguicho");
if($conexion->connect_error){
    die("Error de conexión: ".$conexion->connect_error);
}
?>
