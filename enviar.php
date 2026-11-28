<?php

session_start();

// Comprobar que el formulario se haya enviado mediante POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recibir los datos del formulario
    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $tipo_ayuda = trim($_POST["tipo_ayuda"] ?? "");
    $mensaje = trim($_POST["mensaje"] ?? "");

    // Crear un arreglo para almacenar los errores
    $errores = [];

    // Validar que ningún campo esté vacío
    if (
        empty($nombre) ||
        empty($correo) ||
        empty($telefono) ||
        empty($tipo_ayuda) ||
        empty($mensaje)
    ) {
        $errores[] = "Todos los campos son obligatorios.";
    }

    // Validar el correo electrónico
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo electrónico no es válido.";
    }

    // Validar que el teléfono tenga exactamente 8 dígitos
    if (!preg_match("/^[0-9]{8}$/", $telefono)) {
        $errores[] = "El teléfono debe contener exactamente 8 dígitos.";
    }

    // Validar que el mensaje tenga al menos 20 caracteres
    if (strlen($mensaje) < 20) {
        $errores[] = "El mensaje debe tener al menos 20 caracteres.";
    }

    // Si existen errores, mostrarlos
    if (!empty($errores)) {

        echo "<h2>No se pudo enviar tu solicitud</h2>";

        foreach ($errores as $error) {
            echo "<p>" . htmlspecialchars($error) . "</p>";
        }

        echo '<a href="contacto.php">Volver al formulario</a>';

        exit();
    }

    // Guardar los datos necesarios para la página de agradecimiento
    $_SESSION["nombre"] = $nombre;
    $_SESSION["tipo_ayuda"] = $tipo_ayuda;

    // Redirigir a la página de agradecimiento
    header("Location: gracias.php");
    exit();

} else {

    // Si alguien intenta ingresar directamente a enviar.php
    header("Location: contacto.php");
    exit();
}

?>