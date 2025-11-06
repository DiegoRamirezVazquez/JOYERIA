<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/nosotros.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link rel="stylesheet" href="css/modo_oscuro.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/modo_oscuro.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tienda online de joyas: anillos, collares y pulseras">
    <meta name="keywords" content="anillos, collares y pulseras, joyeria en linea, ofertas">
    <meta name="author" content="MONJO JOYERIA">
    <title>WhishList de Joyería</title>

</head>
<body class="nosotros">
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

<header class="hero-video">
    <video class="hero-video__bg" autoplay muted loop playsinline>
      <source src="https://cdn.pixabay.com/video/2020/03/30/34590-402333480_large.mp4" type="video/mp4" />
      Tu navegador no soporta video de fondo.
    </video>
    <div class="hero-video__contenido container">
      <h1>Nosotros</h1>
      <p>Joyas con alma. Hechas para durar y recordar.</p>
    </div>
  </header>

   <main id="contenido" class="container">
    <section>
      <h2 class="section-title">Nuestra Historia</h2>
      <p >Nuestra joyería nació con la idea de ofrecer piezas únicas que acompañen los momentos más importantes de la vida. Con dedicación y pasión por el arte de la joyería, hemos construido una trayectoria basada en la calidad, la confianza y el buen gusto.</p>
      <p class="quote">“Cada pieza es un capítulo que empieza en tus manos.”</p>
    </section>

    <section class="card--with-icon">
      <div class="icon-circle" aria-hidden="true"><i class="fa-solid fa-bullseye"></i></div>
      <div>
        <h2 class="section-title">Misión</h2>
        <p>Brindar joyas exclusivas y de alta calidad que transmitan emociones y fortalezcan lazos, ofreciendo a cada cliente una experiencia cálida y memorable.</p>
      </div>
    </section>

    <section class="card--with-icon">
      <div class="icon-circle" aria-hidden="true"><i class="fa-solid fa-eye"></i></div>
      <div>
        <h2 class="section-title">Visión</h2>
        <p>Consolidarnos como una joyería reconocida por su autenticidad, innovación y excelencia, siendo el lugar donde cada persona encuentre la pieza perfecta para expresar su esencia.</p>
      </div>
    </section>

    <section>
      <h2 class="section-title">Valores</h2>
      <ul class="checklist">
        <li><strong>Calidad:</strong> Seleccionamos cuidadosamente cada material para garantizar la durabilidad y belleza de nuestras joyas.</li>
        <li><strong>Atención al Cliente:</strong> Nos esforzamos por ofrecer un servicio personalizado y cercano, entendiendo las necesidades de cada cliente.</li>
        <li><strong>Innovación:</strong> Estamos en constante búsqueda de nuevas tendencias y técnicas para ofrecer diseños modernos y exclusivos.</li>
        <li><strong>Responsabilidad:</strong> Nos comprometemos con prácticas éticas y sostenibles en la producción de nuestras joyas.</li>
      </ul>
    </section>

  <!-- Sección Términos y Condiciones -->
  <section id="terminos">
    <h2 class="section-title">Términos y Condiciones</h2>
    <p>
      Bienvenido al sitio web de <strong>MONJO Joyería</strong>. Al navegar, registrarte o realizar una compra en nuestro portal, 
      aceptas los presentes Términos y Condiciones. Te recomendamos leerlos con atención antes de hacer uso de nuestros servicios.
    </p>
    <ul>
      <li>
        <strong>Uso del sitio:</strong> El contenido de este sitio es para uso personal y no comercial. Queda prohibida la reproducción,
        distribución o modificación de cualquier elemento sin autorización expresa de MONJO.
      </li>
      <li>
        <strong>Disponibilidad de productos:</strong> Todos nuestros artículos son elaborados cuidadosamente, por lo que su disponibilidad 
        puede variar. En caso de no contar con existencias, notificaremos al cliente oportunamente y se ofrecerán alternativas o reembolsos.
      </li>
      <li>
        <strong>Precios y pagos:</strong> Los precios están expresados en moneda local e incluyen impuestos aplicables. MONJO se reserva 
        el derecho de actualizar precios, promociones o descuentos sin previo aviso. Los pagos deberán realizarse únicamente a través 
        de los métodos autorizados en nuestra tienda en línea.
      </li>
      <li>
        <strong>Envíos y entregas:</strong> Realizamos envíos a nivel nacional mediante servicios de mensajería confiables. Los tiempos de 
        entrega son estimados y pueden variar según la ubicación del cliente o causas externas a nuestra empresa.
      </li>
      <li>
        <strong>Devoluciones y cambios:</strong> Aceptamos devoluciones de productos defectuosos o dañados durante el envío, siempre que se 
        notifique dentro de los primeros 7 días hábiles tras la entrega. No se aceptan devoluciones por mal uso o desgaste normal.
      </li>
      <li>
        <strong>Propiedad intelectual:</strong> Todas las fotografías, logotipos, descripciones y diseños publicados en el sitio web 
        pertenecen a MONJO Joyería. Queda prohibido el uso indebido de los mismos.
      </li>
    </ul>
    <p>
      Al continuar navegando en nuestro sitio, reconoces haber leído, entendido y aceptado los presentes Términos y Condiciones.
    </p>
  </section>

  <!-- Sección Políticas de Privacidad -->
  <section id="politicas">
    <h2 class="section-title">Políticas de Privacidad</h2>
    <p>
      En <strong>MONJO Joyería</strong> nos tomamos muy en serio la privacidad de nuestros clientes. La información personal que nos compartes
      es tratada con la más alta confidencialidad y únicamente con fines legítimos relacionados con tu experiencia de compra.
    </p>
    <ul>
      <li>
        <strong>Datos recolectados:</strong> Podremos solicitar información como nombre, correo electrónico, teléfono, dirección de entrega 
        y métodos de pago, siempre con tu consentimiento y para procesar tus pedidos de manera eficiente.
      </li>
      <li>
        <strong>Uso de la información:</strong> Los datos se utilizan exclusivamente para fines de facturación, envío de productos, 
        comunicación con el cliente y, si así lo autorizas, para el envío de promociones y novedades de MONJO.
      </li>
      <li>
        <strong>Protección de datos:</strong> Implementamos medidas técnicas y administrativas para proteger tu información frente a accesos 
        no autorizados, pérdidas o alteraciones.
      </li>
      <li>
        <strong>No compartimos tu información:</strong> MONJO Joyería no vende, alquila ni transfiere tus datos personales a terceros, salvo 
        en los casos exigidos por la ley o cuando sea necesario para cumplir con procesos de pago o logística de envíos.
      </li>
      <li>
        <strong>Derechos del usuario:</strong> Tienes el derecho de acceder, corregir o solicitar la eliminación de tus datos en cualquier 
        momento. Puedes contactarnos a través de nuestros canales de atención para ejercer estos derechos.
      </li>
      <li>
        <strong>Cookies:</strong> Nuestro sitio utiliza cookies para mejorar tu experiencia de navegación, personalizar contenido y analizar 
        el tráfico del sitio. Puedes desactivarlas en la configuración de tu navegador si lo prefieres.
      </li>
    </ul>
    <p>
      Al utilizar nuestro sitio web, aceptas las prácticas aquí descritas. Cualquier modificación a estas políticas será notificada a través 
      de este mismo portal.
    </p>
  </section>

</main>




<!------------------------------------------------------------------------------------------------>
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