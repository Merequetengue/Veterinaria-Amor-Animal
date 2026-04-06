
<?php /* conocenos.php */ ?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Clínica Veterinaria Amor Animal – ¿Quiénes somos?</title>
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

  <!-- Header fijo -->
  <header class="site-header" role="banner" aria-label="Barra de navegación principal">
    <div class="nav-container">
      <div class="nav-left">
        <a href="index.php" class="logo-link" aria-label="Ir a inicio">
          <img src="img/logotipo.png" alt="Logotipo de la Clínica Veterinaria Amor Animal" class="logo">
        </a>
      </div>

      <nav class="nav-center" role="navigation" aria-label="Enlaces principales">
        <a href="conocenos.php" aria-current="page">CONÓCENOS</a>
        <a href="servicios.php">SERVICIOS</a>
        <a href="citas.php">CITAS</a>
      </nav>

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

      <button class="nav-toggle" aria-label="Abrir menú" aria-controls="mobile-menu" aria-expanded="false">☰</button>
    </div>
  </header>

  <!-- Título de la página -->
  <div class="page-title-bar">¿QUIENES SOMOS?</div>

  <!-- Doble carrusel sincronizado -->
  <main class="about-page container" role="main">
    <section class="double-carousel" aria-label="Sobre la clínica">

      <!-- Carrusel de texto -->
      <div class="text-carousel carousel" data-group="about">
        <button class="carousel-btn prev" aria-label="Anterior" data-dir="prev">‹</button>

        <div class="carousel-track">
          <div class="slide is-active">
            <article class="about-slide">
              <h3>Filosofía</h3>
              <p>Cuidamos la salud y bienestar de cada mascota con empatía, ciencia y respeto por la familia que la acompaña.</p>
            </article>
          </div>
          <div class="slide">
            <article class="about-slide">
              <h3>Misión</h3>
              <p>Ofrecer atención veterinaria integral, accesible y humana, promoviendo prevención y educación responsable.</p>
            </article>
          </div>
          <div class="slide">
            <article class="about-slide">
              <h3>Visión</h3>
              <p>Ser la clínica de confianza en la comunidad, reconocida por la calidad médica y el trato cálido.</p>
            </article>
          </div>
        </div>

        <button class="carousel-btn next" aria-label="Siguiente" data-dir="next">›</button>

        <div class="carousel-dots" aria-label="Indicadores">
          <button class="dot is-active" aria-label="Filosofía"></button>
          <button class="dot" aria-label="Misión"></button>
          <button class="dot" aria-label="Visión"></button>
        </div>
      </div>

      <!-- Carrusel de imágenes (sincronizado con el de texto) -->
      <div class="image-carousel carousel" data-group="about">
        <button class="carousel-btn prev" aria-label="Imagen anterior" data-dir="prev">‹</button>

        <div class="carousel-track">
          <div class="slide is-active"><img src="img/mision.png" alt="Equipo veterinario atendiendo con cariño"></div>
          <div class="slide"><img src="img/mision.png" alt="Consulta con instrumentos médicos"></div>
          <div class="slide"><img src="img/vision.png" alt="Mascotas felices en la comunidad"></div>
        </div>

        <button class="carousel-btn next" aria-label="Imagen siguiente" data-dir="next">›</button>

        <div class="carousel-dots" aria-label="Indicadores">
          <button class="dot is-active" aria-label="Filosofía"></button>
          <button class="dot" aria-label="Misión"></button>
          <button class="dot" aria-label="Visión"></button>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer" role="contentinfo" aria-label="Pie de página">
    <p>© <?php echo date('Y'); ?> Clínica Veterinaria Amor Animal. Todos los derechos reservados.</p>
  </footer>

  <script  <script src="js/main.js"></script>
</body>
