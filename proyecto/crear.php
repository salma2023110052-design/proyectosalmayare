<?php
include("includes/database.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $telefono = $_POST["telefono"];
    $correo = $_POST["correo"];
    $direccion = $_POST["direccion"];
    $ciudad = $_POST["ciudad"];
    $estado = $_POST["estado"];
    $codigo_postal = $_POST["codigo_postal"];
    $fecha_nacimiento = $_POST["fecha_nacimiento"];
    $genero = $_POST["genero"];

    /* ===== VALIDACIONES AGREGADAS ===== */

    if(empty($nombre) || empty($apellido) || empty($telefono) || empty($correo) || empty($fecha_nacimiento) || empty($genero)){
        echo "<script>alert('Todos los campos obligatorios deben llenarse'); window.history.back();</script>";
        exit();
    }

    if(strlen($telefono) != 10 || !is_numeric($telefono)){
        echo "<script>alert('El teléfono debe tener 10 dígitos numéricos'); window.history.back();</script>";
        exit();
    }

    if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
        echo "<script>alert('Correo no válido'); window.history.back();</script>";
        exit();
    }

    /* ===== FIN VALIDACIONES ===== */

    $sql = "INSERT INTO contactos 
    (nombre, apellido, telefono, correo, direccion, ciudad, estado, codigo_postal, fecha_nacimiento, genero)
    VALUES 
    ('$nombre','$apellido','$telefono','$correo','$direccion','$ciudad','$estado','$codigo_postal','$fecha_nacimiento','$genero')";

    mysqli_query($conexion, $sql);
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Crear Contacto</title>
    <link rel="stylesheet" href="build/css/style.css">
    <script src="build/js/validations.js"></script>
</head>
<body>

<div class="header">Agregar Contacto</div>

<div class="container-form">
<form method="POST" onsubmit="return validarFormulario();">

<input type="text" name="nombre" placeholder="Nombre">
<input type="text" name="apellido" placeholder="Apellido">
<input type="text" name="telefono" placeholder="Teléfono">
<input type="email" name="correo" placeholder="Correo">
<input type="text" name="direccion" placeholder="Dirección">
<input type="text" name="ciudad" placeholder="Ciudad">
<input type="text" name="estado" placeholder="Estado">
<input type="text" name="codigo_postal" placeholder="Código Postal">
<input type="date" name="fecha_nacimiento">

<select name="genero">
<option value="">Seleccione género</option>
<option value="Masculino">Masculino</option>
<option value="Femenino">Femenino</option>
</select>

<button type="submit">Guardar</button>
<a href="index.php" class="btn-volver">Volver</a>

</form>
</div>

</body>
</html>