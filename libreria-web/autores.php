<?php include("conexion.php"); ?>
<?php include("includes/header.php"); ?>

<h2>Listado de Autores</h2>

<table>
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Ciudad</th>
    <th>País</th>
</tr>

<?php
$sql = $conexion->query("SELECT * FROM autores");

while ($fila = $sql->fetch(PDO::FETCH_ASSOC)) {
    $nombre = $fila['nombre'] . " " . $fila['apellido'];

    echo "<tr>
        <td>{$fila['id_autor']}</td>
        <td>$nombre</td>
        <td>{$fila['ciudad']}</td>
        <td>{$fila['pais']}</td>
    </tr>";
}
?>
</table>

<?php include("includes/footer.php"); ?>