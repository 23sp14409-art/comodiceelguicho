<?php include("includes/auth.php"); ?>
<?php include("includes/header.php"); ?>
<h2>Bienvenido <?php echo $_SESSION['usuario']; ?></h2>
<?php include("config/conexion.php"); 
$res=$conexion->query("SELECT SUM(total) as total FROM ventas");
$row=$res->fetch_assoc();
echo "<h3>Total vendido: $".$row['total']."</h3>";
?>
<?php include("includes/footer.php"); ?>
