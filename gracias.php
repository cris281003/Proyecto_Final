<?php

session_start();

// Recuperar los datos guardados en la sesión
$nombre = $_SESSION["nombre"] ?? "Amigo/a";
$tipo_ayuda = $_SESSION["tipo_ayuda"] ?? "tu colaboración";

?>

<?php include "header.php"; ?>

<main>

    <section class="gracias contenedor">

        <h1>¡Muchas gracias, <?php echo htmlspecialchars($nombre); ?>!</h1>

        <p>
            Hemos recibido tu solicitud para colaborar mediante:
            <strong><?php echo htmlspecialchars($tipo_ayuda); ?></strong>.
        </p>

        <p>
            En Huellitas San Carlos agradecemos tu interés y compromiso
            con nuestros animales rescatados.
        </p>

        <p>
            ¡Cada pequeño gesto puede cambiar una vida!
        </p>

        <a href="index.php" class="boton">Volver al inicio</a>

    </section>

</main>

<?php

// Eliminar los datos de la sesión después de mostrarlos
unset($_SESSION["nombre"]);
unset($_SESSION["tipo_ayuda"]);

?>

<?php include "footer.php"; ?>