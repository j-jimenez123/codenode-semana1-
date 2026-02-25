<?php
$errores = [];
$respuesta = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = htmlspecialchars($_POST["nombre"]);
    $email = htmlspecialchars($_POST["email"]);
    $edad = htmlspecialchars($_POST["edad"]);
    $mensaje = htmlspecialchars($_POST["mensaje"]);

    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio.";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El email no es válido.";
    }

    if (empty($edad) || !is_numeric($edad)) {
        $errores[] = "La edad debe ser un número.";
    }

    if (empty($mensaje)) {
        $errores[] = "El mensaje no puede estar vacío.";
    }

    if (empty($errores)) {
        $respuesta = "Formulario enviado correctamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado del formulario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<header>
    <h1>Resultado</h1>
</header>

<main>

<?php if (!empty($errores)): ?>
    <div class="error">
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php else: ?>
    <div class="success">
        <p><?php echo $respuesta; ?></p>
    </div>
<?php endif; ?>

<a href="index.html">Volver al formulario</a>

</main>

<footer>
    <p>&copy; 2026 CodeNode</p>
</footer>

</body>
</html>