<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>MONJO JOYERIA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Tienda online de joyas: anillos, collares y pulseras">
  <meta name="keywords" content="anillos, collares y pulseras, joyeria en linea, ofertas">
  <meta name="author" content="MONJO JOYERIA">


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <link rel="stylesheet" href="css/index.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body class="bg-light">

  <nav id="titulo" class="navbar text-white py-3">
    <div class="container">
      <h1 id="logo">MONJO JOYERIA</h1>
    </div>
  </nav>

    <div class="container-fluid bg-rojo">
      <div class="container">   
        <div class="row align-items-start">
          <div class="col-md-7 text-center">
            <br><br>
            <h1 class="mb-3">50% DE DESCUENTO <br>EN LA COMPRA DE ANILLOS</h1>
            <a href="{{ route('registro.mostrar') }}">
              <button class="btn">COMPRAR AHORA</button>
            </a>
            <br><br>
            <h3>Celebra tu amor con piezas únicas en oro y plata. <br> Solo por tiempo limitado.</h3>
            <br>
          <a href="{{ route('landingpage') }}">
              <button class="btn">¡¡CONOCE MAS DE NOSOTROS!!</button>
          </a>          
          </div>
          <div class="col-md-5 text-center">
            <br> 
            <div class="row g-1">
              <div class="col-6">
                <img src="https://img.kwcdn.com/product/1e13cb99990/54d43029-f9d3-4ac6-8df6-991f573f3682_1140x1140.jpeg" class="img-fluid rounded shadow" alt="Anillo 1">
              </div>
              <div class="col-6">
                <img src="https://brilloencanto.shop/cdn/shop/files/photo1693196689.jpg" class="img-fluid rounded shadow" alt="Anillo 2">
              </div>
              <div class="col-6 mt-1">
                <img src="https://i.pinimg.com/originals/a8/88/c9/a888c98576896dc956a7312de4f11001.jpg" class="img-fluid rounded shadow" alt="Anillo 3">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  <footer class="footer  text-white py-1">
    <div class="container text-center">
      <p>2025 MONJO JOYERIA. Todos los derechos reservados</p>
    </div>
  </footer>

</body>
</html>
