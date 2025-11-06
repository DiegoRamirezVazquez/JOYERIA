$(document).ready(function() {
  $("#loginForm").on("submit", function(event) {
    let valido = true;

    // Limpiar errores anteriores
    $(".text-danger").remove();
    $("#loginForm input").removeClass("input-error");

    const email = $("#email").val().trim();
    const password = $("#password").val().trim();

    // Validación correo
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(email === "") {
      $("#email").after('<span class="text-danger">El correo es obligatorio.</span>');
      $("#email").addClass("input-error");
      valido = false;
    } else if(!emailPattern.test(email)) {
      $("#email").after('<span class="text-danger">Formato de correo inválido.</span>');
      $("#email").addClass("input-error");
      valido = false;
    }

    // Validación contraseña
    if(password === "") {
      $("#password").after('<span class="text-danger">La contraseña es obligatoria.</span>');
      $("#password").addClass("input-error");
      valido = false;
    }

    if(!valido) {
      event.preventDefault(); // Evita envío si hay errores
    }
  });
});