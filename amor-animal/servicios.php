
<?php /* servicios.php */ ?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Clínica Veterinaria Amor Animal – Nuestros Servicios</title>
  <link rel="stylesheet" href="css/styles.css" />
  <style>
    .page-title-bar{
      color: var(--blanco);
      text-align: center;
      font-weight: 800;
      letter-spacing: .06em;
      padding: .65rem 1rem;
      position: sticky; top: 0; z-index: 1000;
      box-shadow: 0 2px 6px rgba(0,0,0,.15);
    }
  </style>
</head>
<body>

  <!-- ===== Header global (mismo que en index) ===== -->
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
  <!-- Barra secundaria con el título de la página -->
  <div class="page-title-bar">NUESTROS SERVICIOS</div>
  <!-- Cuerpo dividido en dos: carrusel arriba, servicios abajo -->
  <main class="services-page container" role="main">

    <!-- Carrusel superior -->
    <section class="carousel" aria-roledescription="carousel" aria-label="Galería de servicios">
      <button class="carousel-btn prev" aria-label="Imagen anterior" data-dir="prev">‹</button>

      <div class="carousel-track">
        <!-- Asegúrate de tener estas imágenes en /img/ -->
        <div class="slide is-active"><img src="img/consulta.png" alt="Consulta general veterinaria"></div>
        <div class="slide"><img src="img/Vacunacion.png" alt="Vacunación para mascotas"></div>
        <div class="slide"><img src="img/desparasitacion.png" alt="Desparasitación y control de parásitos"></div>
        <div class="slide"><img src="img/cirugia.png" alt="Cirugía veterinaria"></div>
        <div class="slide"><img src="img/estetica.png" alt="Estética, baño y corte"></div>
      </div>

      <button class="carousel-btn next" aria-label="Imagen siguiente" data-dir="next">›</button>

      <div class="carousel-dots" aria-label="Indicadores de carrusel">
        <button class="dot is-active" aria-label="Ir a Consulta"></button>
        <button class="dot" aria-label="Ir a Vacunación"></button>
        <button class="dot" aria-label="Ir a Desparasitación"></button>
        <button class="dot" aria-label="Ir a Cirugía"></button>
        <button class="dot" aria-label="Ir a Estética"></button>
      </div>
    </section>

    <!-- Servicios (selección) -->
    <section class="services-grid" aria-label="Listado de servicios">
      

    
      <article class="service-card" tabindex="0" data-services-target="0">
        <img src="img/serv-icon-consulta.png" alt="" aria-hidden="true">
        <h3>Consulta General</h3>
        <p>Evaluación integral y recomendaciones de cuidado.</p>
        <button class="btn btn-danger select-service" aria-label="Ver imagen de Consulta General">Ver</button>
      </article>

      <article class="service-card" tabindex="0" data-services-target="1">
        <img src="img/serv-icon-vacunacion.png" alt="" aria-hidden="true">
        <h3>Vacunación</h3>
        <p>Programa de vacunas según edad y especie.</p>
        <button class="btn btn-danger select-service" aria-label="Ver imagen de Vacunación">Ver</button>
      </article>

      <article class="service-card" tabindex="0" data-services-target="2">
        <img src="img/serv-icon-desparasitacion.png" alt="" aria-hidden="true">
        <h3>Desparasitación</h3>
        <p>Prevención y tratamiento de parásitos internos/externos.</p>
        <button class="btn btn-danger select-service" aria-label="Ver imagen de Desparasitación">Ver</button>
      </article>

      <article class="service-card" tabindex="0" data-services-target="3">
        <img src="img/serv-icon-cirugia.png" alt="" aria-hidden="true">
        <h3>Cirugía</h3>
        <p>Procedimientos con protocolos de seguridad y seguimiento.</p>
        <button class="btn btn-danger select-service" aria-label="Ver imagen de Cirugía">Ver</button>
      </article>

      <article class="service-card" tabindex="0" data-services-target="4">
        <img src="img/serv-icon-estetica.png" alt="" aria-hidden="true">
        <h3>Estética</h3>
        <p>Baño, corte y atención de piel y pelaje.</p>
        <button class="btn btn-danger select-service" aria-label="Ver imagen de Estética">Ver</button>
      </article>
    </section>
   </main>

  <footer class="site-footer" role="contentinfo" aria-label="Pie de página">
    <p>© <?php echo date('Y'); ?> Clínica Veterinaria Amor Animal. Todos los derechos reservados.</p>
  </footer>

  <script src="js/main.js"></script>
</body>
