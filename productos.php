<?php include("includes/auth.php"); ?>
<?php include("config/conexion.php"); ?>
<?php include("includes/header.php"); ?>
<h2>Productos</h2>
<a href="agregar_producto.php">Agregar</a>
<?php
$res=$conexion->query("SELECT * FROM productos");
while($row=$res->fetch_assoc()){
echo "<div class='card'>";
echo "<img src='".$row['imagen']."'><br>";
echo $row['nombre']." $".$row['precio']."<br>";
echo "Stock: ".$row['stock']."<br>";
echo "<a href='guardar_venta.php?id=".$row['id']."' class='btn'>Comprar</a>";
echo "</div>";
}
?>
<?php include("includes/footer.php"); ?>
