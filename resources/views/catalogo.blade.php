<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/catalogo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/modo_oscuro.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tienda online de joyas: anillos, collares y pulseras">
    <meta name="keywords" content="anillos, collares y pulseras, joyeria en linea, ofertas">
    <meta name="author" content="MONJO JOYERIA">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <title>Catálogo de Joyería</title>
    
       
</head>
<body class="catalogo">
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

<section id="collares">
  <hr>
  <h2 class="titulos">COLLARES</h2>
  <hr>

  <div class="tabla-collares">
    <figure>
      <img class="img_collares" src="https://cdn.shopify.com/s/files/1/2128/7599/files/mini-ballon-gold-initial-necklace-collares-ac1527v-j99087-a-842248.png?v=1746679539" alt="Collar Letra D">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Collar de letra D<br>$1,850</figcaption>
    </figure>

    <figure>
      <img class="img_collares" src="https://cdn.shopify.com/s/files/1/1768/9457/files/2024-01-16-16-37-58_jpg.webp?v=1743642742" alt="Collar Solitario de diamantes">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Collar solitario diamantes<br>$2,750</figcaption>
    </figure>

    <figure>
      <img class="img_collares" src="https://cdn.shopify.com/s/files/1/1768/9457/products/image_52f024be-2412-4ed9-8432-48720e710eaf.jpg?v=1725513717" alt="Collar Letra E">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Collar de letra E<br>$1,250</figcaption>
    </figure>

    <figure>
      <img class="img_collares" src="https://cdn.shopify.com/s/files/1/0614/1349/0745/files/COLLARCORAZONPERSONALIZADOPOSTSAMAZON-01.png?v=1722187603" alt="Collar A de corazon">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Collar de corazon, letra A<br>$1,200</figcaption>
    </figure>

     <figure>
      <img class="img_collares" src="https://cdn.shopify.com/s/files/1/0022/6233/5547/files/minimalo1.jpg?v=1755288985" 
      alt="Collar de eslabón ">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Collar de eslabón <br>$1,250</figcaption>
    </figure>

    <figure>
      <img class="img_collares" src="https://cdn.shopify.com/s/files/1/0022/6233/5547/files/ONEPERLITAGRIS.jpg?v=1751410106" 
      alt="Collar con perla barroca">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Collar con perla barroca<br>$1,950</figcaption>
    </figure>

    <figure>
      <img class="img_collares" src="https://cdn.shopify.com/s/files/1/0565/5530/7098/files/photo10-02-2474457p.m..png?v=1731522178" 
      alt="Collar en oro de 18 k">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Collar en oro de 18 k<br>$2,950</figcaption>
    </figure>
  
    <figure>
      <img class="img_collares" src="https://cdn.shopify.com/s/files/1/0626/2305/6033/files/16.jpg?v=1722050570" 
      alt="esmeralda central, plata S925n">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Collar esmeralda central<br>$12,000</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://jamesfree.com/cdn/shop/files/RobertoCoinCursiveGoldLetter.png" 
      alt="Inicial de escritura diminuta">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Inicial de escritura diminuta <br>$650</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://jamesfree.com/cdn/shop/files/ROBERTO-COIN-AURORA-18K-GOLD-DIAMOND-NECKLACE-7773788AJ17X-copy_720x.jpg?v=1754582161" 
      alt="Collar de estrella de princesa">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Collar estrella de princesa<br>$550</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://jamesfree.com/cdn/shop/files/Roberto-Coin-Tiny-Treasures-18K-White-Gold-Cross-Pendant-with-Diamonds-001154AYCHX0_720x.jpg?v=1754580514" 
      alt="Collar de cruz de diamantes">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Collar de cruz de diamantes<br>$950</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://jamesfree.com/cdn/shop/files/Screenshot2024-11-12at12.20.01PM_720x.png?v=1731432008" 
      alt="Collar con colgante de pavé">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Collar con colgante de pavé<br>$1,200</figcaption>
    </figure>

  </div>
</section>

<section id="anillos">
  <hr>
  <h2 class="titulos">ANILLOS</h2>
  <hr>

  <div class="tabla-collares">
    <figure>
      <img class="img_collares" src="https://cdn.shopify.com/s/files/1/0643/1778/4306/files/IMG_20230731_145115.jpg?v=1725896243" alt="Anillo Pandora Deluxe Line">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Anillo Pandora Deluxe Line<br>$750</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://res2022.jeulia.com/imagick/v2/product/JEPR0103/1/800x800/M1-925silver_G1-si-crystal_G2-si-crystal_G3-si-crystal.jpg" alt="Anillo de promeso">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Anillo corazon trenzado<br>$2,250</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://images.openai.com/static-rsc-1/93eerwj6CXRLCdQtfhpAqYrC0vbUiycDvSnuZSWvXbYR--Gxye6fGnh-OXV8HuNr5gNXccJQI0nkbIGVIbpL5nnNDNa1wztgg_I9UcmVntO-wFODtbHr-I7zrU8L9x0MmVx3K35DUK_-fgSIdJszsw7bvns01K9VCZmAgTNmyOEeeBVnAc5IbraIVBaRu4zjIVZtaEmxbagZ2kwTlUXoBmh5sdO-rXEXOYlj4PBjx8o" alt="Anillo corazon Jeulia">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Anillo corazon Jeulia<br>$2,250</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://cdn.shopify.com/s/files/1/0281/8011/9630/files/anillopromesaplata925parejapitayajoyeria.jpg?v=1738279981" alt="Set anillos">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Set de Anillos Infinity<br>$920</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://images.openai.com/thumbnails/url/mI06sHicDclJDoIwFADQEyEGqwyJMSUiYBQcwGljaClDFFrlI9RTeR1vo2_7vp8CQDSWqrKaPqUAlipA6uEgbyCBkg4or9Sm4EKUdT57TP9n4SA1Xbo3un7l68wtAjit16O7TeO58c6xiENFPwRmdeF8wcOUmC-2YY6TOeTo2i20O-bN8QFpMvOGxlghJaJEW1yp7yBSKjZPosru5MRcSnbaam6LsX6Pz7feQJPo1v0AaFk9dw" 
      alt="Anillo Swarovski Rare ">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Anillo Swarovski Rare<br>$1,750</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://images.openai.com/static-rsc-1/c-LZ5k09hsjjJOui3z9mOVmRgxZMBId7dzXRFXqRpJTNekgNLBe_yrKLIu9Jg62soFRZaM7xAVdKI1raNXZweSccNkLW_2nOuMnAHREyClcEsmdhB8D-BRN3o71uOgN3uZo5TkAATVY-sS6KcifFJQiBLB9txn29vcsPCUvx_EWwUsw1c-kNeAQZ43nbvybNW4pNUQWJBo7QaKb2Jqe2r898o0RXW_IiEDTtTYkNG5M" 
      alt="Anillo Oscar Hamsa Ring">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Anillo Oscar Hamsa Ring<br>$650</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://www.kazmexico.com/cdn/shop/files/AC3A9938-049F-4A93-8F79-DA1EFF47CF31_590x.png?v=1750058107" 
      alt="Anillo single row ring">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Anillo single row ring<br>$290</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://reginacastillo.mx/cdn/shop/products/Anillo_Churumbela_3D_Joyeria_Regina_Castillo_A_299_1_2.jpg?v=1709582129&width=900" 
      alt="Churumbela Ring">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Churumbela Ring<br>$2,300</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://www.readyourheart.com/cdn/shop/files/TripleSplitShankEmeraldPaveEngagementRing_1.jpg?v=1693298020" 
      alt="Emerald Pave Ring">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Emerald Pave Ring<br>$2,990</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://tse2.mm.bing.net/th/id/OIP.MsK3HY7Z67VQeB3yOrMBSgHaHa?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3" 
      alt="Emerald Halo Moissanite">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Emerald Halo Moissanite<br>$3,100</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://www.datocms-assets.com/25216/1675321008-halo-rd-1ct-plain-front-white.jpg?q=100&fm=jpg&fit=crop&w=1200&h=1200" 
      alt="Round I Halo Ring">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Round I Halo Ring<br>$3,100</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://i.etsystatic.com/17210700/r/il/5cf948/2370297554/il_fullxfull.2370297554_3nva.jpg" 
      alt="Emerald Cut Moissanite">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Emerald Cut Moissanite<br>$2,600</figcaption>
    </figure>
  </div>
</section>

<section id="pulseras">
  <hr>
  <h2 class="titulos">PULSERAS</h2>
  <hr>

  <div class="tabla-collares">
    <figure>
      <img class="img_collares" src="https://cdn.shopify.com/s/files/1/0723/2222/0333/files/Pulsera_10_kilates_eslabones_de_estoperoles_cuadrados..jpg?v=1732655553" alt="Pulsera eslabones cuadrados oro 10k">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Pulsera eslabones cuadrados Oro 10k<br>$12,495</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://cdn.shopify.com/s/files/1/0723/2222/0333/files/Pulsera_de_oro_solido_en_10_kilates_con_eslabon_ovalado_ultra_delgado_y_tres_dijes_de_cruces_lisas..jpg?v=1746038066" alt="Pulsera cruces oro 10k">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Pulsera con dijes de cruces Oro 10k<br>$5,095</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://berger.com.mx/wp-content/uploads/2024/07/TL-51933B.jpg" alt="Pulsera Berger diamantes TL-51933B">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Pulsera Berger diamantes Ref. TL-51933B<br>$3,219</figcaption>
    </figure>
    <figure>
      <img class="img_collares" src="https://berger.com.mx/wp-content/uploads/2021/12/n_40676B-550x636.jpg" alt="Pulsera Berger diamantes Ref. 44845B">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Pulsera Berger diamantes Ref. 44845B<br>$3,250</figcaption>
    </figure>

    <figure>
      <img class="img_collares" src="https://berger.com.mx/wp-content/uploads/2022/01/jan_2022_50275B-550x636.jpg" 
      alt="Pulsera Berger Ref. 50275B">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Pulsera Berger <br>Ref. 50275B<br>$1,205</figcaption>
    </figure>

    <figure>
      <img class="img_collares" src="https://berger.com.mx/wp-content/uploads/2021/12/n_45106B-550x636.jpg" 
      alt="Pulsera Berger pavé Ref. 49274B">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Pulsera Berger pavé Ref. 49274B<br>$2,109</figcaption>
    </figure>

    <figure>
      <img class="img_collares" src="https://berger.com.mx/wp-content/uploads/2021/12/n_49276B-550x636.jpg" 
      alt="Pulsera Berger zafiros y diamantes">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Pulsera Berger con zafiros y diamantes.<br>&3.999</figcaption>
    </figure>

    <figure>
      <img class="img_collares" src="https://berger.com.mx/wp-content/uploads/2021/12/n_45000B-550x636.jpg" 
      alt="Pulsera Berger rubíes y diamantes Ref. 45000B">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Pulsera Berger con rubíes y diamantes Ref. 45000B<br>$2,199</figcaption>
    </figure>
  
    <figure>
      <img class="img_collares" src="https://berger.com.mx/wp-content/uploads/2023/03/03_28_2023_43641B.jpg" 
      alt="Pulsera Berger esmeraldas y diamantes Ref. 43641B">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Berger con esmeraldas<br>$1,299</figcaption>
    </figure>

    <figure>
      <img class="img_collares" src="https://berger.com.mx/wp-content/uploads/2021/12/n_50062B-550x636.jpg" 
      alt="Pulsera Berger Ref. 50062B">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Pulsera Berger Ref. 50062B<br>$1,100</figcaption>
    </figure>

    <figure>
      <img class="img_collares" src="https://berger.com.mx/wp-content/uploads/2022/01/jan_2022_50121B-550x636.jpg" 
      alt="Pulsera Berger Ref. 50121B">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Pulsera Berger Ref. 50121B<br>$1,200</figcaption>
    </figure>
  
    <figure>
      <img class="img_collares" src="https://images.openai.com/thumbnails/url/SX0lD3icDclJDoIwAADAFwECIkpijGFT2YzsXgiWhkUoBRqlvMrv-Bud63w_FSF4UjgOIjBSTGDBkAcS2HIiOakBC_qOm6oe4xqVh2H_P-XoFjsT-G5AmaYUvEJfcj7VzCFetGdvCj4Mb5ReOjFW6YryV83ATu4lY1BF4WhtJKN9WVGV2qYgoziDog6ibWlkCUrXzYLuPTDUAcjdLCWOPeGIzngoGkc-ndsQ5e37B65mP6Q" 
      alt="Pulsera de lujo referencia general">
      <button class="overlay-icon">+</button>
      <button class="overlay-corazon"><img src="https://cdn-icons-png.flaticon.com/512/535/535285.png" alt="Corazon"></button>
      <figcaption>Pulsera de lujo (referencia)<br>$999</figcaption>
    </figure>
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