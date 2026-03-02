<?php
include("includes/database.php");

$id = $_GET["id"];

$sql = "DELETE FROM contactos WHERE id=$id";
mysqli_query($conexion, $sql);

header("Location: index.php");
exit();
?>