<?php include("conexion.php"); ?>
<?php include("includes/header.php"); ?>

<h2 class="mb-4">📚 Libros Disponibles</h2>

<div class="row">

<?php
$sql = $conexion->query("SELECT * FROM titulos");

while ($fila = $sql->fetch(PDO::FETCH_ASSOC)) {
?>

<div class="col-md-4 mb-4">
    <div class="card shadow h-100">
        <div class="card-body">
            <h5 class="card-title"><?php echo $fila['titulo']; ?></h5>
            <p class="card-text">
                <strong>Tipo:</strong> <?php echo $fila['tipo']; ?><br>
                <strong>Precio:</strong> $<?php echo $fila['precio']; ?><br>
                <strong>Fecha:</strong> <?php echo $fila['fecha_pub']; ?>
            </p>
        </div>
    </div>
</div>

<?php } ?>

</div>

<?php include("includes/footer.php"); ?>