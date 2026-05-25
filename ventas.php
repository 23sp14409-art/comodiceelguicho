<?php include("includes/auth.php"); ?>
<?php include("config/conexion.php"); ?>
<?php include("includes/header.php"); ?>
<h2>Ventas</h2>
<?php
$sql="SELECT ventas.*, productos.nombre FROM ventas JOIN productos ON ventas.producto_id=productos.id";
$res=$conexion->query($sql);
while($row=$res->fetch_assoc()){
echo "<p>".$row['nombre']." Cantidad: ".$row['cantidad']." Total: $".$row['total']."</p>";
}
?>
<?php include("includes/footer.php"); ?>
