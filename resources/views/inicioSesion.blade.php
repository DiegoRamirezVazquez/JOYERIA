 
 <!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>REGISTRO MONJO JOYERIA</title>
  <link rel="stylesheet" href="css/inicioSesion.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tienda online de joyas: anillos, collares y pulseras">
    <meta name="keywords" content="anillos, collares y pulseras, joyeria en linea, ofertas">
    <meta name="author" content="MONJO JOYERIA">
</head>
<body>

    <div class="login-container">
      <h3>MONJO JOYERIA</h3>
    <h2>Iniciar Sesión</h2>
    <form id="loginForm" method="POST" action="{{ route('login.enviar') }}" novalidate>
    @csrf      
      <label for="email">Correo electrónico</label>
      <input type="email" id="email" name="email" required>
      <small class="text-danger d-block" id="error-email"></small>

      <label for="password">Contraseña</label>
      <input type="password" id="password" name="password" required>
      <small class="text-danger d-block" id="error-password"></small>

      <button type="submit">Entrar</button>
    </form>

    <div class="link">
      ¿Ya tienes cuenta?
      <a href="{{ route('registro.mostrar') }}">Registrarse</a>
    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="js/validacioninicio.js"></script>


</body>
</html>
 