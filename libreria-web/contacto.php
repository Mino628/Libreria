<?php include("includes/header.php"); ?>

<h2>Contáctanos</h2>

<form action="guardar_contacto.php" method="POST" onsubmit="return validarFormulario()">

    <input type="text" name="nombre" placeholder="Nombre completo" required>

    <input type="email" name="correo" placeholder="Correo electrónico" required>

    <input type="text" name="asunto" placeholder="Asunto" required>

    <textarea name="comentario" placeholder="Escribe tu mensaje..." required></textarea>

    <button type="submit">Enviar</button>
</form>

<?php include("includes/footer.php"); ?>