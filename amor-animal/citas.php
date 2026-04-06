
<?php ?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Agendar Cita – Clínica Veterinaria Amor Animal</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    /* ===== Estilos  de Citas ===== */

    .page-title-bar{
      color: var(--blanco);
      text-align: center;
      font-weight: 800;
      letter-spacing: .06em;
      padding: .65rem 1rem;
      position: sticky; top: 0; z-index: 1000;
      box-shadow: 0 2px 6px rgba(0,0,0,.15);
    }

    .scheduler{
      max-width: 1200px; margin: 1rem auto; padding: 0 1rem;
      display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;
    }

    /* Tarjeta envolvente para ambos paneles */
    .card{
      background: #fffaf2;
      border-radius: 16px;
      box-shadow: 0 2px 10px rgba(0,0,0,.08);
      padding: 1rem;
    }

    /* ===== Calendario (izquierda) ===== */
    .calendar-header{
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: .5rem;
    }
    .calendar-title{
      font-weight: 700;
    }
    .cal-nav-btn{
      background: rgba(255,255,255,.85);
      border: 0; border-radius: 999px; padding: .35rem .65rem;
      cursor: pointer; box-shadow: 0 1px 4px rgba(0,0,0,.12);
    }
    .weekdays{
      display: grid; grid-template-columns: repeat(7, 1fr);
      gap: .25rem; margin-bottom: .25rem; font-weight: 700; color: #444; text-align: center;
    }
    .days{
      display: grid; grid-template-columns: repeat(7, 1fr);
      gap: .25rem;
    }
    .day{
      background: var(--crema);
      border-radius: 10px;
      padding: .55rem .4rem;
      text-align: center;
      cursor: pointer;
      min-height: 52px;
      display: flex; align-items: center; justify-content: center;
      transition: transform .08s ease, box-shadow .15s ease;
    }
    .day:hover{ transform: translateY(-1px); box-shadow: 0 2px 6px rgba(0,0,0,.08); }
    .day.disabled{ opacity: .35; cursor: not-allowed; }
    .day.today{ outline: 2px solid #1b5776; }
    .day.selected{ background: #eaf7fa; outline: 3px solid #2bbf6f; }

    /* ===== Horarios (derecha) ===== */
    .slots-header{
      display:flex; align-items:center; justify-content:space-between;
      margin-bottom:.5rem;
    }
    .slots-title{ font-weight: 800; }
    .slots-list{
      display:flex; flex-direction:column; gap:.5rem;
    }
    .slot-row{
      display:grid; grid-template-columns: 120px 1fr; gap:.75rem; align-items:center;
      background:#f0f3f5; border-radius:8px; padding:.35rem .5rem;
    }
    .slot-hour{ font-weight:700; color:#444; }
    .chips{ display:flex; gap:.4rem; flex-wrap:wrap; }
    .chip{
      padding:.25rem .6rem; border-radius:999px; font-size:.85rem; color:#fff; font-weight:700;
      display:inline-flex; align-items:center; gap:.35rem; cursor:pointer; user-select:none;
    }
    .chip.available{ background: var(--verde); }
    .chip.occupied{ background: var(--rojo); cursor:not-allowed; }
    .chip.selected{ outline: 2px solid #106c3a; box-shadow: 0 0 0 3px rgba(43,191,111,.2); }

    /* CTA inferior */
    .cta-bar{
      max-width: 1200px; margin: 1rem auto; padding: 0 1rem;
      display:flex; justify-content:center;
    }
    .cta-bar .btn{
      min-width: 260px; border-radius: 999px; font-size: 1.05rem;
    }

    /* Responsive */
    @media (max-width: 900px){
      .scheduler{ grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

  <!-- ===== Header global ===== -->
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
  <!-- Barra secundaria con el título de la página (estilo de la referencia) -->
  <div class="page-title-bar">CITAS</div>

  <!-- ===== Cuerpo dividido: Calendario + Horarios ===== -->
  <main class="scheduler" aria-label="Agendar cita">
    <!-- Calendario (izquierda) -->
    <section class="card" aria-label="Calendario mensual">
      <div class="calendar-header">
        <button class="cal-nav-btn" id="prevMonth" aria-label="Mes anterior">‹</button>
        <h2 class="calendar-title" id="calTitle">Mes actual</h2>
        <button class="cal-nav-btn" id="nextMonth" aria-label="Mes siguiente">›</button>
      </div>
      <div class="weekdays">
        <div>L</div><div>M</div><div>X</div><div>J</div><div>V</div><div>S</div><div>D</div>
      </div>
      <div class="days" id="calDays" role="grid" aria-label="Cuadrícula de días"></div>
    </section>

    <!-- Horarios (derecha) -->
    <section class="card" aria-label="Horarios disponibles para el día seleccionado">
      <div class="slots-header">
        <h2 class="slots-title" id="slotsTitle">Hoy</h2>
        <span aria-hidden="true">🗓️</span>
      </div>
      <div class="slots-list" id="slotsList">
        <!-- filas de horarios se generan dinámicamente -->
      </div>
    </section>
  </main>

  <!-- CTA: Agendar -->
  <div class="cta-bar">
    <button class="btn btn-primary" id="btnAgendar" disabled>Agendar cita</button>
  </div>

  <!-- Scripts -->
  <script src="js/main.js"></script>
  <script src="js/citas.js"></script>

  <?php
    // (Opcional) Si recibes POST desde otra página, aquí podrías confirmar
    // Este ejemplo no guarda en servidor; la reserva se maneja en el JS con localStorage.
  ?>
</body>
</html>
