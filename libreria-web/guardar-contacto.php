<?php
include("conexion.php");

if ($_POST) {
    $sql = "INSERT INTO contacto (nombre, correo, asunto, comentario)
            VALUES (:nombre, :correo, :asunto, :comentario)";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':nombre' => $_POST['nombre'],
        ':correo' => $_POST['correo'],
        ':asunto' => $_POST['asunto'],
        ':comentario' => $_POST['comentario']
    ]);

    echo "<script>
        alert('Mensaje enviado correctamente');
        window.location='contacto.php';
    </script>";
}
?>