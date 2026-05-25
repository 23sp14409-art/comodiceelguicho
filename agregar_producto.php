<?php include("includes/auth.php"); ?>
<?php include("includes/header.php"); ?>
<script src="assets/js/validaciones.js"></script>
<form name="formProd" action="guardar_producto.php" method="POST" enctype="multipart/form-data" onsubmit="return validarProducto()">
Nombre:<input name="nombre"><br>
Precio:<input name="precio"><br>
Stock:<input name="stock"><br>
Imagen:<input type="file" name="imagen"><br>
<button>Guardar</button>
</form>
<?php include("includes/footer.php"); ?>
