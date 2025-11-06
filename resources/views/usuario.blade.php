<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/usuario.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="css/modo_oscuro.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tienda online de joyas: anillos, collares y pulseras">
    <meta name="keywords" content="anillos, collares y pulseras, joyeria en linea, ofertas">
    <meta name="author" content="MONJO JOYERIA">
    <title>Usuario</title>
    
       
</head>
<body class="usuario">
<!-- BARRA DE NAVEGACIÓN -->
<nav id="titulo" class="navbar navbar-dark bg-dark py-3 sticky-top shadow-sm">
  <div class="d-flex align-items-center me-3">
  <a href="javascript:void(0)" class="me-2" onclick="openSidebar()">
    <img src="https://cdn-icons-png.flaticon.com/512/2099/2099153.png" alt="Menu" class="icono">
  </a>
  </div>
  <div>
  <h1 id="logo" class="text-white m-0">MONJO JOYERIA</h1>
</div>


  <div class="d-flex align-items-center ms-auto gap-3 iconos">
      <a href="{{ route('landingpage') }}">
        <img src="https://cdn-icons-png.flaticon.com/512/845/845022.png" alt="Home" class="icono">
      </a>

      <a href="{{ route('catalogo') }}#collares">
        <img src="https://cdn-icons-png.flaticon.com/512/17690/17690714.png" alt="Collares" class="icono">
      </a>

      <a href="{{ route('catalogo') }}#anillos">
        <img src="https://cdn-icons-png.flaticon.com/512/2569/2569786.png" alt="Anillos" class="icono">
      </a>

      <a href="{{ route('catalogo') }}#pulseras">
        <img src="https://cdn-icons-png.flaticon.com/512/5108/5108970.png" alt="Pulseras" class="icono">
      </a>

      <a href="{{ route('carrito') }}">
        <img src="https://cdn-icons-png.flaticon.com/512/4555/4555971.png" alt="Carrito" class="icono">
      </a>

      <a href="{{ route('wishlist') }}">
        <img src="https://cdn-icons-png.flaticon.com/512/2370/2370577.png" alt="Wishlist" class="icono">
      </a>

      <a href="{{ route('usuario') }}">
        <img src="https://cdn-icons-png.flaticon.com/512/6676/6676016.png" alt="Usuario" class="icono">
      </a>
    </div>
</nav>

<!-- SIDEBAR -->
<div id="sidebar" class="sidebar py-3">
        <ul class="menu-options">
            <li class="switch">
                <i class='bx bxs-sun' ></i>
                <i class='bx bxs-moon' ></i>
            </li>
      </ul>
  <a href="javascript:void(0)" class="closebtn" onclick="closeSidebar()">&times;</a>
  <br><br><br><br><br><br>
  <h4>ACERCA DE MONJO</h4>
  <a href="{{ route('nosotros') }}">Sobre nosotros</a>
  <a href="{{ route('nosotros') }}#terminos">Términos y Condiciones</a>
  <a href="{{ route('nosotros') }}#politicas">Políticas y Privacidad</a>

  <br>

  <h4>AYUDA</h4>
  <a href="{{ route('preguntas') }}">Preguntas frecuentes</a>
  <a href="{{ route('metodos') }}">Métodos de pago</a>
  <a href="{{ route('referencias') }}">Referencias</a>
  <br>
  <h4>&copy; 2025 MONJO.</h4>
</div>


<!---------------------------------------------------------------------------------------------------------->

<section class="usuario-container">
    
    <!-- Perfil principal -->
    <div class="perfil-card">
      <img class="avatar" src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Usuario">
      <h2>Fernando Romo</h2>
      <p>Email: fernandoromo@hotmail.com</p>
      <p>Miembro desde: Enero 2023</p>
      
      <div class="acciones">
        <button>Editar perfil</button>
        <button class="logout">Cerrar sesión</button>
      </div>
    </div>


    <div class="usuario-opciones">
      <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/711/711191.png" alt="Historial">
        <h3>Historial de compras</h3>
        <p>Revisa tus pedidos anteriores.</p>
      </div>

      <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/833/833472.png" alt="Wishlist">
        <h3>Wishlist</h3>
        <p>Accede a tus productos favoritos.</p>
      </div>

      <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/484/484167.png" alt="Direcciones">
        <h3>Direcciones guardadas</h3>
        <p>Gestiona tus direcciones de envío.</p>
      </div>

      <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/1570/1570887.png" alt="Pago">
        <h3>Métodos de pago</h3>
        <p>Guarda tus tarjetas de pago.</p>
      </div>

      <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/992/992651.png" alt="Notificaciones">
        <h3>Notificaciones</h3>
        <p>Configura alertas y recordatorios.</p>
      </div>

      <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135810.png" alt="Soporte">
        <h3>Soporte</h3>
        <p>¿Necesitas ayuda? Contáctanos.</p>
      </div>

      <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/1828/1828961.png" alt="Configuración">
        <h3>Configuración</h3>
        <p>Ajusta tu cuenta y preferencias.</p>
      </div>

      <div class="card">
        <img src="https://cdn-icons-png.flaticon.com/512/149/149852.png" alt="Recompensas">
        <h3>Recompensas</h3>
        <p>Consulta tus puntos y beneficios.</p>
      </div>
    </div>

  </section>


<!---------------------------------------------------------------------------------------------------------->

<!-- FOOTER -->
  <footer>
    <div class="footer">
      <div class="div_con">
        <h4>CONTACTOS</h4><br>
        <div >
        <a class="logos_a" href="https://facebook.com" target="_blank">
          <img class="logos" src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook">
        </a>
        <a class='logos_a' href="https://instagram.com" target="_blank">
          <img class="logos" src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram">
        </a>
        <a class="logos_a" href="https://twitter.com" target="_blank">
          <img class="logos" src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="Twitter">
        </a>
        </div>
      </div>
      <div>
        <h4>ACERCA DE MONJO</h4>
        <a href="{{ route('nosotros') }}">Nosotros</a><br>
        <a href="{{ route('nosotros') }}#terminos">Términos y Condiciones</a><br>
        <a href="{{ route('nosotros') }}#politicas">Políticas de privacidad</a><br>
      </div>

      <div>
        <h4>AYUDA</h4>
        <a href="{{ route('preguntas') }}">Preguntas frecuentes</a><br>
        <a href="{{ route('metodos') }}">Métodos de pago</a>
      </div>

      <div>
        <p class="copy">&copy; 2025 MONJO.</p>
        <a href="{{ route('referencias') }}">Referencias</a>
      </div>
    </div>
  </footer>  

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function openSidebar() {
  document.getElementById("sidebar").style.width = "300px"; // ancho del menú
}

function closeSidebar() {
  document.getElementById("sidebar").style.width = "0";
}
</script>
 <script src="js/mod.js"></script>

</body>
</html>
