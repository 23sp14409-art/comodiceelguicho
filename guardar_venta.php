<?php
include("config/conexion.php");
$id=$_GET['id'];
$res=$conexion->query("SELECT * FROM productos WHERE id=$id");
$p=$res->fetch_assoc();
if($p['stock']>0){
$nuevo=$p['stock']-1;
$total=$p['precio'];
$conexion->query("UPDATE productos SET stock=$nuevo WHERE id=$id");
$conexion->query("INSERT INTO ventas(producto_id,cantidad,total) VALUES($id,1,$total)");
}
header("Location: ventas.php");
?>
