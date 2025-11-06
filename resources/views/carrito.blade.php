<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/carrito.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/modo_oscuro.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tienda online de joyas: anillos, collares y pulseras">
    <meta name="keywords" content="anillos, collares y pulseras, joyeria en linea, ofertas">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <meta name="author" content="MONJO JOYERIA">
    <title>Mi Carrito</title>
    
       
</head>
<body class="carrito">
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
 <section id="carrito">
    <div class="contenedor">
      <img class="img_regalo" src="https://cdn-icons-png.flaticon.com/512/5952/5952829.png">
      <h2 class="titulo">Mi Carrito</h2>
    </div>

    <hr>
    <div class="carrito-container">
      
      <div class="carrito-item">
        <img src="https://cdn.shopify.com/s/files/1/2128/7599/files/mini-ballon-gold-initial-necklace-collares-ac1527v-j99087-a-842248.png?v=1746679539" alt="Collar Letra D">
        <h4>Collar Letra D</h4>
        <p>Precio: $1,850</p>
        <p class="cantidad">Cantidad: 1</p>
        <div class="botones">
          <button>-</button>
          <button>+</button><br>
          </div>
          <div class="botones">
          <button class="delete">Eliminar</button>
        </div>
      </div>

      <div class="carrito-item">
        <img src="https://cdn.shopify.com/s/files/1/0723/2222/0333/files/Pulsera_10_kilates_eslabones_de_estoperoles_cuadrados..jpg?v=1732655553" alt="Pulsera oro 10k">
        <h4>Pulsera oro 10k</h4>
        <p>Precio: $2,500</p>
        <p class="cantidad">Cantidad: 2</p>
        <div class="botones">
          <button>-</button>
          <button>+</button><br>
          </div>
          <div class="botones">
          <button class="delete">Eliminar</button>
        </div>
      </div>

      <div class="carrito-item">
        <img src="https://berger.com.mx/wp-content/uploads/2023/03/03_28_2023_44845B.jpg" alt="Reloj de lujo">
        <h4>Brazalete de lujo</h4>
        <p>Precio: $18,500</p>
        <p class="cantidad">Cantidad: 1</p>
        <div class="botones">
          <button>-</button>
          <button>+</button><br>
          </div>
          <div class="botones">
          <button class="delete">Eliminar</button>
        </div>
      </div>

      <div class="carrito-item">
        <img src="https://cdn.shopify.com/s/files/1/0022/6233/5547/files/ONEPERLITAGRIS.jpg?v=1751410106" alt="Collar con perla barroca">
        <h4>Collar con perla barroca</h4>
        <p>Precio: $1,950</p>
        <p class="cantidad">Cantidad: 1</p>
        <div class="botones">
          <button>-</button>
          <button>+</button><br>
          </div>
          <div class="botones">
          <button class="delete">Eliminar</button>
        </div>
      </div>

      <div class="carrito-item">
        <img src="https://jamesfree.com/cdn/shop/files/Roberto-Coin-Tiny-Treasures-18K-White-Gold-Cross-Pendant-with-Diamonds-001154AYCHX0_720x.jpg?v=1754580514" alt="Collar cruz diamantes">
        <h4>Collar cruz diamantes</h4>
        <p>Precio: $950</p>
        <p class="cantidad">Cantidad: 3</p>
        <div class="botones">
          <button>-</button>
          <button>+</button><br>
          </div>
          <div class="botones">
          <button class="delete">Eliminar</button>
        </div>
      </div>

      <div class="carrito-item">
        <img src="https://berger.com.mx/wp-content/uploads/2022/01/jan_2022_50275B-550x636.jpg" alt="Anillo solitario">
        <h4>Anillo solitario</h4>
        <p>Precio: $3,200</p>
        <p class="cantidad">Cantidad: 1</p>
        <div class="botones">
          <button>-</button>
          <button>+</button><br>
          </div>
          <div class="botones">
          <button class="delete">Eliminar</button>
        </div>
      </div>

      <div class="carrito-item">
        <img src="https://jamesfree.com/cdn/shop/files/ROBERTO-COIN-AURORA-18K-GOLD-DIAMOND-NECKLACE-7773788AJ17X-copy_720x.jpg?v=1754582161" alt="Collar estrella princesa">
        <h4>Collar estrella princesa</h4>
        <p>Precio: $550</p>
        <p class="cantidad">Cantidad: 2</p>
        <div class="botones">
          <button>-</button>
          <button>+</button><br>
        </div>
        <div class="botones">
        <button class="delete">Eliminar</button>
        </div>
      </div>

    </div>

    <br>
    <hr>
    <h3 id="carrito-total">Total: $29,500</h3>
    <hr>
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
