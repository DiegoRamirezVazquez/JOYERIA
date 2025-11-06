<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/wishlist.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/modo_oscuro.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tienda online de joyas: anillos, collares y pulseras">
    <meta name="keywords" content="anillos, collares y pulseras, joyeria en linea, ofertas">
    <meta name="author" content="MONJO JOYERIA">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <title>WhishList de Joyería</title>

</head>
<body class="wishlist">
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

<!------------------------------------------------------------------------------------------------>

<div class="encabezado">
  <img class="img_regalo" src="https://cdn-icons-png.flaticon.com/512/3521/3521696.png">
  <h2 class="titulos">Wishlist</h2>
</div>

<hr>

<table class="wishlist-table">
  <tr>
    <th>ID</th>
    <th>Imagen</th>
    <th>Nombre</th>
    <th>Tipo</th>
    <th>Acciones</th>
  </tr>

  <tr>
    <td>001</td>
    <td><img class="img_producto" src="https://cdn.shopify.com/s/files/1/0723/2222/0333/files/Pulsera_10_kilates_eslabones_de_estoperoles_cuadrados..jpg?v=1732655553"></td>
    <td>Pulsera oro 10k eslabones cuadrados</td>
    <td>Pulsera</td>
    <td>
    <button class="btn-icon share"><img src="https://cdn-icons-png.flaticon.com/128/786/786306.png" alt="🔗 Share"></button>
    <button class="btn-icon edit"><img src="https://cdn-icons-png.flaticon.com/128/84/84380.png" alt="✏️ Edit"></button>
    <button class="btn-icon delete"><img src="https://cdn-icons-png.flaticon.com/128/7666/7666109.png" alt="🗑️ Delete"></button>
    </td>
  </tr>

  <tr>
    <td>105</td>
    <td><img class="img_producto" src="https://res2022.jeulia.com/imagick/v2/product/JEPR0103/1/800x800/M1-925silver_G1-si-crystal_G2-si-crystal_G3-si-crystal.jpg" width="80"></td>
    <td>Anillo corazon trenzado</td>
    <td>Anillo</td>
    <td>
    <button class="btn-icon share"><img src="https://cdn-icons-png.flaticon.com/128/786/786306.png" alt="🔗 Share"></button>
    <button class="btn-icon edit"><img src="https://cdn-icons-png.flaticon.com/128/84/84380.png" alt="✏️ Edit"></button>
    <button class="btn-icon delete"><img src="https://cdn-icons-png.flaticon.com/128/7666/7666109.png" alt="🗑️ Delete"></button>
    </td>
  </tr>

  <tr>
    <td>002</td>
    <td><img class="img_producto" src="https://cdn.shopify.com/s/files/1/0723/2222/0333/files/Pulsera_de_oro_solido_en_10_kilates_con_eslabon_ovalado_ultra_delgado_y_tres_dijes_de_cruces_lisas..jpg?v=1746038066" width="80"></td>
    <td>Pulsera oro 10k con cruces</td>
    <td>Pulsera</td>
    <td>
    <button class="btn-icon share"><img src="https://cdn-icons-png.flaticon.com/128/786/786306.png" alt="🔗 Share"></button>
    <button class="btn-icon edit"><img src="https://cdn-icons-png.flaticon.com/128/84/84380.png" alt="✏️ Edit"></button>
    <button class="btn-icon delete"><img src="https://cdn-icons-png.flaticon.com/128/7666/7666109.png" alt="🗑️ Delete"></button>
    </td>
  </tr>

  <tr>
    <td>003</td>
    <td><img class="img_producto" src="https://berger.com.mx/wp-content/uploads/2024/07/TL-51933B.jpg" width="80"></td>
    <td>Pulsera Berger diamantes Ref. TL-51933B</td>
    <td>Pulsera</td>
    <td>
    <button class="btn-icon share"><img src="https://cdn-icons-png.flaticon.com/128/786/786306.png" alt="🔗 Share"></button>
    <button class="btn-icon edit"><img src="https://cdn-icons-png.flaticon.com/128/84/84380.png" alt="✏️ Edit"></button>
    <button class="btn-icon delete"><img src="https://cdn-icons-png.flaticon.com/128/7666/7666109.png" alt="🗑️ Delete"></button>
    </td>
  </tr>

  <tr>
    <td>004</td>
    <td><img class="img_producto" src="https://cdn.shopify.com/s/files/1/0614/1349/0745/files/COLLARCORAZONPERSONALIZADOPOSTSAMAZON-01.png?v=1722187603" width="80"></td>
    <td>Collar de corazon, letra A</td>
    <td>Collar</td>
    <td>
    <button class="btn-icon share"><img src="https://cdn-icons-png.flaticon.com/128/786/786306.png" alt="🔗 Share"></button>
    <button class="btn-icon edit"><img src="https://cdn-icons-png.flaticon.com/128/84/84380.png" alt="✏️ Edit"></button>
    <button class="btn-icon delete"><img src="https://cdn-icons-png.flaticon.com/128/7666/7666109.png" alt="🗑️ Delete"></button>
    </td>
  </tr>
</table>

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
<script src="js/validacionPromociones.js"></script>
<script>
function openSidebar() {
  document.getElementById("sidebar").style.width = "300px"; // ancho del menú
}

function closeSidebar() {
  document.getElementById("sidebar").style.width = "0";
}
</script>
 <script src="js/mod.js"></script>
</html>