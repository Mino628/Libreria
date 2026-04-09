function validarFormulario() {
    let correo = document.querySelector("input[name='correo']").value;

    if (!correo.includes("@")) {
        alert("Correo inválido");
        return false;
    }

    return true;
}