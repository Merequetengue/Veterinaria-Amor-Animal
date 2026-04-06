
<?php ?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
  <title>Clínica Veterinaria Amor Animal – Inicio</title>
  <link rel="stylesheet" href="css/styles.css" />
</head>
<body>

  <!-- Header fijo  -->
  <header class="site-header" role="banner" aria-label="Barra de navegación principal">
    <div class="nav-container">
      <!-- Izquierda: Logo -->
      <div class="nav-left">
        <a href="index.php" class="logo-link" aria-label="Ir a inicio">
          <img src="img/logotipo.png" alt="Logotipo de la Clínica Veterinaria Amor Animal" class="logo">
        </a>
      </div>

      <!-- Centro: Enlaces -->
      <nav class="nav-center" role="navigation" aria-label="Enlaces principales">
        <a href="conocenos.php">CONÓCENOS</a>
        <a href="servicios.php">SERVICIOS</a>
        <a href="citas.php">CITAS</a>
      </nav>

      <!-- Derecha: Redes -->
      <div class="nav-right">
        <div class="social">
          <a href="https://facebook.com" target="_blank" aria-label="Facebook">
            <img src="img/icon-facebook.png" alt="Facebook">
          </a>
          <a href="https://instagram.com" target="_blank" aria-label="Instagram">
            <img src="img/icon-instagram.svg" alt="Instagram">
          </a>
          <a href="https://wa.me/5215555555555" target="_blank" aria-label="WhatsApp">
            <img src="img/icon-whatsapp.svg" alt="WhatsApp">
          </a>
        </div>
        <div class="user-actions">
          <a class="btn btn-primary" href="citas.php">Iniciar</a>
          <a class="link-sm" href="recuperar.php">¿Olvidaste la contraseña?</a>
        </div>
      </div>

      <!-- Botón hamburguesa -->
      <button class="nav-toggle" aria-label="Abrir menú" aria-controls="mobile-menu" aria-expanded="false">☰</button>
    </div>

  </header>
    <!-- Menú móvil desplegable 

    <div id="mobile-menu" class="mobile-menu" hidden>
      <a href="conocenos.php">CONÓCENOS</a>
      <a href="servicios.php">SERVICIOS</a>
      <a href="citas.php">CITAS</a>
      <div class="mobile-social">
        <a href="https://facebook.com" target="_blank">Facebook</a>
        <a href="https://instagram.com" target="_blank">Instagram</a>
        <a href="https://wa.me/5215555555555" target="_blank">WhatsApp</a>
      </div>
      <a class="btn btn-primary w-100" href="citas.php">Iniciar</a>
      <a class="link-sm" href="recuperar.php">¿Olvidaste la contraseña?</a>
    </div>
  </header>-->

  <!--  Carrusel -->
  <section class="hero" aria-label="Carrusel principal de mascotas">
    <!-- Logo superpuesto en esquina superior izquierda -->


    <div class="carousel" aria-roledescription="carousel">
      <button class="carousel-btn prev" aria-label="Imagen anterior" data-dir="prev">‹</button>

      <div class="carousel-track">
        <div class="slide is-active">
          <img src="img/hero1.png" alt="Mascotas sobre fondo azul/verde">
        </div>
        <div class="slide">
          <img src="img/hero2.png" alt="Perros y gatos felices">
        </div>
        <div class="slide">
          <img src="img/hero3.png" alt="Atención veterinaria con cariño">
        </div>
      </div>

      <button class="carousel-btn next" aria-label="Imagen siguiente" data-dir="next">›</button>

      <div class="carousel-dots" aria-label="Indicadores de carrusel">
        <button class="dot is-active" aria-label="Ir a la imagen 1"></button>
        <button class="dot" aria-label="Ir a la imagen 2"></button>
        <button class="dot" aria-label="Ir a la imagen 3"></button>
      </div>
    </div>
  </section>

  <!-- Tarjetas de información (20% + 20% + 20% + 40%) -->
  <section class="info-blocks" aria-label="Bloques informativos">
    <!-- Bloque 1: Agenda tu cita -->
    <article class="block block-20" aria-label="Agenda tu cita">
      <h3>Agenda Tu Cita</h3>
      <div class="block-media">
        <img src="img/icon-calendar.gif" alt="Icono de calendario">
      </div>
      <ul class="horarios">
        <li><strong>Lunes a Viernes:</strong> 11:00– 18:00</li>
        <li><strong>Sábados:</strong> 9:00 – 15:00</li>
      </ul>
      <a class="btn btn-danger" href="citas.php">Agendar cita</a>
    </article>

    <!-- Bloque 2: Nuestros Servicios -->
    <article class="block block-20" aria-label="Nuestros servicios">
      <h3>Nuestros Servicios</h3>
      <div class="block-media">
        <img src="img/vet.png" alt="Imagen vet">
      </div>
      <a class="btn btn-danger" href="servicios.php">Servicios</a>
    </article>

    <!-- Bloque 3: ¿Quiénes somos? -->
    <article class="block block-20" aria-label="¿Quiénes somos?">

<div class="block-media circle">
  <model-viewer src="img/logo.glb" alt="Logo 3D Amor Animal"
    camera-controls auto-rotate
    style="width: 200px; height: 200px;">
  </model-viewer>
</div>

      <a class="btn btn-danger" href="conocenos.php">Conócenos</a>
    </article>

    <!-- Bloque 4: Mapa -->
    <article class="block block-40" aria-label="Mapa y ubicación">
      <h3>Mapa</h3>
      <div class="map-split">
        <!-- Mitad 1: Dirección -->
        <div class="map-left">
          <div class="direccion">
            <img src="img/puntero_map.png" alt="Icono de ubicación">
            <p>
              <strong>Av. Floresta, #37</strong><br>
              Los Reyes Acaquilpan, EDOMEX
            </p>
          </div>
          <a class="btn btn-danger" target="_blank"
             href="https://www.google.com/maps/search/?api=1&query=Av.+Floresta+37,+Los+Reyes+Acaquilpan,+Edomex">
            Ubicación
          </a>
        </div>

        <!-- Mitad 2: Placeholder del mapa -->
        <div class="map-right">
          <img src="img/Mapa.png" alt="Vista previa del mapa">
        </div>
      </div>
    </article>
  </section>

  <footer class="site-footer" role="contentinfo" aria-label="Pie de página">
    <p>© <?php echo date('Y'); ?> Clínica Veterinaria Amor Animal. Todos los derechos reservados.</p>
  </footer>

  <script src="js/main.js"></script>
</body>
