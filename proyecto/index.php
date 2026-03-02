<?php
include("includes/database.php");
$sql = "SELECT * FROM contactos";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Agenda</title>
    <link rel="stylesheet" href="build/css/style.css">
</head>
<body>

<div class="header">Agenda de Contactos</div>

<div class="container">

<div class="contenedor-boton">
    <a href="crear.php" class="btn-agregar">+ Agregar Contacto</a>
</div>

<table>
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Teléfono</th>
    <th>Correo</th>
    <th>Dirección</th>
    <th>Acciones</th>
</tr>

<?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
<tr>
    <td><?php echo $fila["id"]; ?></td>
    <td><?php echo $fila["nombre"] . " " . $fila["apellido"]; ?></td>
    <td><?php echo $fila["telefono"]; ?></td>
    <td><?php echo $fila["correo"]; ?></td>
    <td><?php echo $fila["direccion"]; ?></td>
    <td>
        <a href="editar.php?id=<?php echo $fila["id"]; ?>" class="btn-editar">Editar</a>
        <a href="eliminar.php?id=<?php echo $fila["id"]; ?>" class="btn-eliminar">Eliminar</a>
    </td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>