<?php
include("includes/database.php");

$id = $_GET['id'];
$resultado = mysqli_query($conexion, "SELECT * FROM contactos WHERE id = $id");
$contacto = mysqli_fetch_assoc($resultado);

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

    $sql = "UPDATE contactos SET 
        nombre='$nombre',
        apellido='$apellido',
        telefono='$telefono',
        correo='$correo',
        direccion='$direccion',
        ciudad='$ciudad',
        estado='$estado',
        codigo_postal='$codigo_postal',
        fecha_nacimiento='$fecha_nacimiento',
        genero='$genero'
        WHERE id=$id";

    mysqli_query($conexion, $sql);
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Contacto</title>
    <link rel="stylesheet" href="build/css/style.css">
    <script src="build/js/validations.js"></script>
</head>
<body>

<div class="header">Editar Contacto</div>

<div class="container-form">
<form method="POST" onsubmit="return validarFormulario();">

<input type="text" name="nombre" value="<?php echo $contacto['nombre']; ?>" placeholder="Nombre">
<input type="text" name="apellido" value="<?php echo $contacto['apellido']; ?>" placeholder="Apellido">
<input type="text" name="telefono" value="<?php echo $contacto['telefono']; ?>" placeholder="Teléfono">
<input type="email" name="correo" value="<?php echo $contacto['correo']; ?>" placeholder="Correo">
<input type="text" name="direccion" value="<?php echo $contacto['direccion']; ?>" placeholder="Dirección">
<input type="text" name="ciudad" value="<?php echo $contacto['ciudad']; ?>" placeholder="Ciudad">
<input type="text" name="estado" value="<?php echo $contacto['estado']; ?>" placeholder="Estado">
<input type="text" name="codigo_postal" value="<?php echo $contacto['codigo_postal']; ?>" placeholder="Código Postal">
<input type="date" name="fecha_nacimiento" value="<?php echo $contacto['fecha_nacimiento']; ?>">

<select name="genero">
<option value="">Seleccione género</option>
<option value="Masculino" <?php if($contacto['genero']=="Masculino") echo "selected"; ?>>Masculino</option>
<option value="Femenino" <?php if($contacto['genero']=="Femenino") echo "selected"; ?>>Femenino</option>
</select>

<button type="submit">Actualizar</button>
<a href="index.php" class="btn-volver">Volver</a>

</form>
</div>

</body>
</html>
