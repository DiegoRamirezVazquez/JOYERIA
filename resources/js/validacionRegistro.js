$(document).ready(function() {
  $("#registroForm").on("submit", function(event) {
    let valido = true;

    // Limpiar mensajes previos
    $("#error-nombre, #error-apellido, #error-email, #error-password").text("");

    const nombre = $("#nombre").val().trim();
    const apellido = $("#apellido").val().trim();
    const email = $("#email").val().trim();
    const password = $("#password").val();

    // Validar nombre
    if(nombre === "") {
      $("#error-nombre").text("El nombre es obligatorio.");
      valido = false;
    }

    // Validar apellido
    if(apellido === "") {
      $("#error-apellido").text("El apellido es obligatorio.");
      valido = false;
    }

    // Validar correo
    const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(email === "") {
      $("#error-email").text("El correo es obligatorio.");
      valido = false;
    } else if(!regexEmail.test(email)) {
      $("#error-email").text("Formato de correo inválido.");
      valido = false;
    }

    // Validar contraseña
    if(password === "") {
      $("#error-password").text("La contraseña es obligatoria.");
      valido = false;
    } else if(password.length < 6) {
      $("#error-password").text("La contraseña debe tener al menos 6 caracteres.");
      valido = false;
    }

    // Evitar envío si hay errores
    if(!valido) {
      event.preventDefault();
    }
  });
});
