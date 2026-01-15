<?php
$seccion = "";
if (isset($_GET["seccion"])) {
    $seccion = $_GET["seccion"];
}

$nombre = "";
$correo = "";
if (isset($_POST["nombre"]) && isset($_POST["correo"])) {
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Proyecto GET y POST</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<div class="menu">
    <a href="index.php?seccion=Inicio">INICIO</a>
    <a href="index.php?seccion=Unidades">UNIDADES</a>
    <a href="index.php?seccion=Contacto">CONTACTO</a>
</div>

<?php if($seccion != ""){ ?>
    <p><b>Sección seleccionada por GET:</b> <?php echo $seccion; ?></p>
<?php } ?>

<hr>

<div class="contenedor">
    <h3>Formulario de contacto (POST)</h3>

    <form method="POST" action="index.php">
        <label class="nombre">Nombre: </label>
        <input type="text" name="nombre"><br><br>
        <label class="correo">Correo: </label>
        <input type="email" name="correo"><br><br>

        <input class="boton" type="submit" value="ENVIAR">
    </form>

    <?php if($nombre != "" && $correo != ""){ ?>
        <hr>
        <p><b>Nombre recibido:</b> <?php echo $nombre; ?></p>
        <p><b>Correo recibido:</b> <?php echo $correo; ?></p>
    <?php } ?>
</div>

</body>
</html>
