function validarFormulario() {

    var nombre = document.querySelector('[name="nombre"]').value.trim();
    var apellido = document.querySelector('[name="apellido"]').value.trim();
    var telefono = document.querySelector('[name="telefono"]').value.trim();
    var correo = document.querySelector('[name="correo"]').value.trim();
    var fecha = document.querySelector('[name="fecha_nacimiento"]').value;
    var genero = document.querySelector('[name="genero"]').value;

    if (nombre === "") {
        alert("El nombre es obligatorio");
        return false;
    }

    if (apellido === "") {
        alert("El apellido es obligatorio");
        return false;
    }

    if (telefono === "" || telefono.length !== 10 || isNaN(telefono)) {
        alert("El teléfono debe tener 10 dígitos numéricos");
        return false;
    }

    if (correo === "" || !correo.includes("@") || !correo.includes(".")) {
        alert("Ingrese un correo válido");
        return false;
    }

    if (fecha === "") {
        alert("Debe seleccionar día, mes y año");
        return false;
    }

    if (genero === "") {
        alert("Debe seleccionar un género");
        return false;
    }

    return true;
}