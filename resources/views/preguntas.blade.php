<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas Frecuentes | MONJO JOYERÍA</title>

    <!-- ✅ Enlace correcto a tu CSS -->
    <link rel="stylesheet" href="{{ asset('css/preguntas.css') }}">
    <link rel="stylesheet" href="{{ asset('css/modo_oscuro.css') }}">

    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>

<body class="preguntas">
    <!-- 🔸 NAVBAR -->
    <nav id="titulo" class="navbar navbar-dark bg-dark py-3 sticky-top shadow-sm">
        <div class="d-flex align-items-center me-3">
            <a href="javascript:void(0)" class="me-2" onclick="openSidebar()">
                <img src="https://cdn-icons-png.flaticon.com/512/2099/2099153.png" alt="Menú" class="icono">
            </a>
        </div>
        <div>
            <h1 id="logo" class="text-white m-0">MONJO JOYERÍA</h1>
        </div>

        <div class="d-flex align-items-center ms-auto gap-3 iconos">
            <a href="{{ route('landingpage') }}"><img src="https://cdn-icons-png.flaticon.com/512/845/845022.png" alt="Home" class="icono"></a>
            <a href="{{ route('catalogo') }}#collares"><img src="https://cdn-icons-png.flaticon.com/512/17690/17690714.png" alt="Collares" class="icono"></a>
            <a href="{{ route('catalogo') }}#anillos"><img src="https://cdn-icons-png.flaticon.com/512/2569/2569786.png" alt="Anillos" class="icono"></a>
            <a href="{{ route('catalogo') }}#pulseras"><img src="https://cdn-icons-png.flaticon.com/512/5108/5108970.png" alt="Pulseras" class="icono"></a>
            <a href="{{ route('carrito') }}"><img src="https://cdn-icons-png.flaticon.com/512/4555/4555971.png" alt="Carrito" class="icono"></a>
            <a href="{{ route('wishlist') }}"><img src="https://cdn-icons-png.flaticon.com/512/2370/2370577.png" alt="Wishlist" class="icono"></a>
            <a href="{{ route('usuario') }}"><img src="https://cdn-icons-png.flaticon.com/512/6676/6676016.png" alt="Usuario" class="icono"></a>
        </div>
    </nav>

    <!-- 🔸 SIDEBAR -->
    <div id="sidebar" class="sidebar py-3">
        <ul class="menu-options">
            <li class="switch">
                <i class='bx bxs-sun'></i>
                <i class='bx bxs-moon'></i>
            </li>
        </ul>
        <a href="javascript:void(0)" class="closebtn" onclick="closeSidebar()">&times;</a>

        <br><br><br><br><br><br>
        <h4>ACERCA DE MONJO</h4>
        <a href="{{ route('nosotros') }}">Sobre nosotros</a>
        <a href="{{ route('nosotros') }}#terminos">Términos y Condiciones</a>
        <a href="{{ route('nosotros') }}#politicas">Políticas y Privacidad</a>

        <h4>AYUDA</h4>
        <a href="{{ route('preguntas') }}">Preguntas frecuentes</a>
        <a href="{{ route('metodos') }}">Métodos de pago</a>
        <a href="{{ route('referencias') }}">Referencias</a>

        <h4>&copy; 2025 MONJO.</h4>
    </div>

    <!-- 🔸 CONTENIDO PRINCIPAL -->
<main class="contenedor_preguntas">
  <h1 class="titulo">Preguntas Frecuentes</h1>
  <section class="faq">

    <details>
      <summary>¿Cuáles son los métodos de pago aceptados?</summary>
      <p>Aceptamos tarjetas de crédito, débito, PayPal y transferencias bancarias.</p>
    </details>

    <details>
      <summary>¿Cuánto tarda el envío?</summary>
      <p>Los envíos nacionales tardan entre 3 a 7 días hábiles dependiendo de la ubicación.</p>
    </details>

    <details>
      <summary>¿Puedo devolver una joya?</summary>
      <p>Sí, siempre que se encuentre en perfectas condiciones y dentro de los primeros 7 días después de recibirla.</p>
    </details>

    <details>
      <summary>¿Las joyas tienen garantía?</summary>
      <p>Sí, todas nuestras joyas cuentan con una garantía de 6 meses contra defectos de fabricación.</p>
    </details>

    <details>
      <summary>¿Realizan envíos internacionales?</summary>
      <p>Sí, realizamos envíos a varios países. Los costos y tiempos varían según el destino.</p>
    </details>

    <details>
      <summary>¿Puedo cancelar mi pedido?</summary>
      <p>Solo puedes cancelar el pedido dentro de las primeras 24 horas después de la compra.</p>
    </details>

    <details>
      <summary>¿Cómo puedo rastrear mi pedido?</summary>
      <p>Recibirás un correo con el número de guía una vez que tu pedido sea enviado.</p>
    </details>

    <details>
      <summary>¿Qué materiales usan en sus joyas?</summary>
      <p>Utilizamos plata 925, acero inoxidable y baño de oro de 18k, dependiendo del modelo.</p>
    </details>

    <details>
      <summary>¿Ofrecen personalización de joyas?</summary>
      <p>Sí, contamos con servicio de grabado y diseños personalizados bajo pedido.</p>
    </details>

    <details>
      <summary>¿Cómo puedo contactar atención al cliente?</summary>
      <p>Puedes escribirnos al correo contacto@monjo.com o vía WhatsApp de lunes a viernes de 9 a 6.</p>
    </details>

    <details>
      <summary>¿Qué pasa si recibo un producto dañado?</summary>
      <p>Por favor contáctanos dentro de las primeras 48 horas con fotos del daño para realizar el reemplazo.</p>
    </details>

    <details>
      <summary>¿Ofrecen envoltura para regalo?</summary>
      <p>Sí, puedes seleccionar la opción de envoltura durante el proceso de compra.</p>
    </details>

    <details>
      <summary>¿Tienen tienda física?</summary>
      <p>Por ahora solo operamos en línea, pero contamos con puntos de recolección en algunas ciudades.</p>
    </details>

    <details>
      <summary>¿Hacen descuentos por compras al mayoreo?</summary>
      <p>Sí, ofrecemos precios especiales para compras mayores a 10 piezas. Contáctanos para más detalles.</p>
    </details>

    <details>
      <summary>¿Cómo puedo cuidar mis joyas?</summary>
      <p>Evita el contacto con perfumes, agua salada o cloro, y guárdalas en un lugar seco y cerrado.</p>
    </details>

  </section>
</main>


    <!-- 🔸 FOOTER -->
    <footer>
        <div class="footer">
            <div class="div_con">
                <h4>CONTACTOS</h4><br>
                <a class="logos_a" href="https://facebook.com" target="_blank"><img class="logos" src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook"></a>
                <a class='logos_a' href="https://instagram.com" target="_blank"><img class="logos" src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram"></a>
                <a class="logos_a" href="https://twitter.com" target="_blank"><img class="logos" src="https://cdn-icons-png.flaticon.com/512/733/733579.png" alt="Twitter"></a>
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

    <!-- 🔸 JS -->
    <script>
        function openSidebar() { document.getElementById("sidebar").style.width = "300px"; }
        function closeSidebar() { document.getElementById("sidebar").style.width = "0"; }
    </script>
    <script src="{{ asset('js/mod.js') }}"></script>
</body>
</html>
