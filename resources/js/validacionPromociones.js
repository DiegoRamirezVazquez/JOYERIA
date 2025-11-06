$(document).ready(function(){
    $("#promocionesForm").on("submit", function(e){
        let valido = true;

        // Limpiar errores previos
        $("#error-nombre, #error-email, #error-producto, #error-material, #error-notificaciones").text("");

        // Validación de campos
        const nombre = $("#nombreUsuario").val().trim();
        const email = $("#email").val().trim();
        const producto = $("#producto").val();
        const materiales = $("input[name='material']:checked").length;
        const notificacion = $("input[name='notificaciones']:checked").length;

        if(nombre === "") {
            $("#error-nombre").text("El nombre es obligatorio.");
            valido = false;
        }

        if(email === "") {
            $("#error-email").text("El email es obligatorio.");
            valido = false;
        } else {
            const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!regexEmail.test(email)) {
                $("#error-email").text("Email no válido.");
                valido = false;
            }
        }

        if(producto === "Seleccion") {
            $("#error-producto").text("Seleccione un producto.");
            valido = false;
        }

        if(materiales === 0) {
            $("#error-material").text("Seleccione al menos un material.");
            valido = false;
        }

        if(notificacion === 0) {
            $("#error-notificaciones").text("Debe seleccionar una opción.");
            valido = false;
        }

        if(!valido) e.preventDefault(); // Evitar envío si hay errores
    });
});