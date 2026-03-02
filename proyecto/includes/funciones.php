<?php
require 'database.php';

function obtenerContactos() {
    global $conn;
    return $conn->query("SELECT * FROM contactos");
}

function obtenerContacto($id) {
    global $conn;
    return $conn->query("SELECT * FROM contactos WHERE id=$id");
}

function crearContacto($data) {
    global $conn;
    $sql = "INSERT INTO contactos 
    (nombre, apellido, telefono, correo, direccion, ciudad, estado, codigo_postal, fecha_nacimiento, genero)
    VALUES 
    ('$data[nombre]', '$data[apellido]', '$data[telefono]', '$data[correo]', '$data[direccion]', '$data[ciudad]', '$data[estado]', '$data[codigo_postal]', '$data[fecha_nacimiento]', '$data[genero]')";
    return $conn->query($sql);
}

function actualizarContacto($data, $id) {
    global $conn;
    $sql = "UPDATE contactos SET
        nombre='$data[nombre]',
        apellido='$data[apellido]',
        telefono='$data[telefono]',
        correo='$data[correo]',
        direccion='$data[direccion]',
        ciudad='$data[ciudad]',
        estado='$data[estado]',
        codigo_postal='$data[codigo_postal]',
        fecha_nacimiento='$data[fecha_nacimiento]',
        genero='$data[genero]'
        WHERE id=$id";
    return $conn->query($sql);
}

function eliminarContacto($id) {
    global $conn;
    return $conn->query("DELETE FROM contactos WHERE id=$id");
}
?>
