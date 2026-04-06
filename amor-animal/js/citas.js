
/* js/citas.js - Lógica de calendario y agenda */

document.addEventListener('DOMContentLoaded', () => {
  // ====== Utilidades de fecha ======
  const fmt = new Intl.DateTimeFormat('es-MX', { weekday: 'long', day: 'numeric', month: 'long' });
  const monthFmt = new Intl.DateTimeFormat('es-MX', { month: 'long', year: 'numeric' });

  // Semana L->D: convertir índice de JS (0=Dom) a 0=Lun…6=Dom
  const jsToMondayIndex = (jsIndex) => (jsIndex === 0 ? 6 : jsIndex - 1);

  // ====== Estado ======
  let current = new Date();              // hoy
  current.setHours(0,0,0,0);
  let viewMonth = new Date(current);     // mes visible
  viewMonth.setDate(1);

  // ====== DOM ======
  const calTitle = document.getElementById('calTitle');
  const calDays  = document.getElementById('calDays');
  const slotsTitle = document.getElementById('slotsTitle');
  const slotsList  = document.getElementById('slotsList');
  const btnAgendar = document.getElementById('btnAgendar');

  // ====== Persistencia (localStorage) ======
  const LS_KEY = 'amor_animal_citas';
  const loadBookings = () => JSON.parse(localStorage.getItem(LS_KEY) || '{}');
  const saveBookings = (data) => localStorage.setItem(LS_KEY, JSON.stringify(data));
  const bookings = loadBookings(); // { 'YYYY-MM-DD': ['HH:MM'] }

  // ====== Genera slots según reglas ======
  function getSlotsFor(date) {
    const day = date.getDay(); // 0=Dom,1=Lun,...6=Sáb
    let start = null, end = null;

    if (day >= 1 && day <= 5) {        // L-V
      start = 11; end = 18;
    } else if (day === 6) {            // Sábado
      start = 9;  end = 15;
    } else {                           // Domingo
      return []; // cerrado
    }

    const slots = [];
    for (let h = start; h <= end; h++) {
      const hh = String(h).padStart(2,'0');
      slots.push(`${hh}:00`);
    }
    return slots;
  }

  // ====== Render calendario mensual ======
  function renderCalendar() {
    calDays.innerHTML = '';
    calTitle.textContent = monthFmt.format(viewMonth).replace(/^\w/, c => c.toUpperCase());

    const firstDayJS = new Date(viewMonth);
    const month = firstDayJS.getMonth();
    const year = firstDayJS.getFullYear();

    const firstWeekdayJS = firstDayJS.getDay();               // 0=Dom
    const leadingBlanks = jsToMondayIndex(firstWeekdayJS);    // 0..6
    const lastDay = new Date(year, month + 1, 0).getDate();   // num de días

    // casillas en blanco al inicio
    for (let i = 0; i < leadingBlanks; i++) {
      const blank = document.createElement('div');
      blank.className = 'day disabled';
      blank.setAttribute('aria-hidden','true');
      calDays.appendChild(blank);
    }

    // días del mes
    for (let d = 1; d <= lastDay; d++) {
      const cellDate = new Date(year, month, d);
      cellDate.setHours(0,0,0,0);

      const dayDiv = document.createElement('button');
      dayDiv.className = 'day';
      dayDiv.type = 'button';
      dayDiv.textContent = d;

      const isToday = cellDate.getTime() === current.getTime();
      if (isToday) dayDiv.classList.add('today');

      // Permitir selección todos los días: L-D (aunque domingo sin slots)
      dayDiv.addEventListener('click', () => {
        // marcar seleccionado
        document.querySelectorAll('.day').forEach(el => el.classList.remove('selected'));
        dayDiv.classList.add('selected');
        renderSlots(cellDate);
      });

      calDays.appendChild(dayDiv);
      // seleccionar inicial: hoy
      if (isToday) {
        dayDiv.classList.add('selected');
      }
    }

    // Render inicial de slots (con hoy si está en mes visible)
    const selected = document.querySelector('.day.selected');
    const selDate = selected ? new Date(year, month, Number(selected.textContent)) : new Date(year, month, 1);
    renderSlots(selDate);
  }

  // ====== Render de horarios del día ======
  let selectedSlot = null; // { dateISO, time }

  function renderSlots(date) {
    const dateISO = date.toISOString().slice(0,10); // YYYY-MM-DD
    const dayLabel = fmt.format(date)
      .replace(/^\w/, c => c.toUpperCase()); // capitalizar primera letra
    slotsTitle.textContent = dayLabel;

    const slots = getSlotsFor(date);
    slotsList.innerHTML = '';

    if (slots.length === 0) {
      const empty = document.createElement('p');
      empty.textContent = 'Sin disponibilidad (cerrado).';
      slotsList.appendChild(empty);
      btnAgendar.disabled = true;
      selectedSlot = null;
      return;
    }

    // Reinicia selección
    selectedSlot = null;
    btnAgendar.disabled = true;

    // ocupados de este día desde localStorage
    const occupiedSet = new Set((bookings[dateISO] || []));

    // Creamos filas por hora (1 chip por hora)
    slots.forEach(time => {
      const row = document.createElement('div');
      row.className = 'slot-row';

      const hour = document.createElement('div');
      hour.className = 'slot-hour';
      hour.textContent = time;

      const chips = document.createElement('div');
      chips.className = 'chips';

      const chip = document.createElement('span');
      chip.className = 'chip';
      chip.textContent = occupiedSet.has(time) ? 'Ocupado' : 'Disponible';
      chip.classList.add(occupiedSet.has(time) ? 'occupied' : 'available');

      if (!occupiedSet.has(time)) {
        chip.addEventListener('click', () => {
          // deseleccionar otros
          document.querySelectorAll('.chip.selected').forEach(c => c.classList.remove('selected'));
          chip.classList.add('selected');
          selectedSlot = { dateISO, time };
          btnAgendar.disabled = false;
        });
      }

      chips.appendChild(chip);
      row.append(hour, chips);
      slotsList.appendChild(row);
    });
  }

  // ====== Navegación de mes ======
  document.getElementById('prevMonth').addEventListener('click', () => {
    viewMonth.setMonth(viewMonth.getMonth() - 1);
    renderCalendar();
  });
  document.getElementById('nextMonth').addEventListener('click', () => {
    viewMonth.setMonth(viewMonth.getMonth() + 1);
    renderCalendar();
  });

  // ====== Acción: Agendar ======
  btnAgendar.addEventListener('click', () => {
    if (!selectedSlot) return;

    const { dateISO, time } = selectedSlot;

    // Guardar ocupación en localStorage
    const data = loadBookings();
    if (!data[dateISO]) data[dateISO] = [];
    if (!data[dateISO].includes(time)) {
      data[dateISO].push(time);
      saveBookings(data);
    }

    // Actualizar vista del día
    renderSlots(new Date(dateISO));

    // Feedback al usuario
    alert(`Cita agendada para ${dateISO} a las ${time}.`);

    // opcional: navegar a confirmación o enviar al servidor con fetch/form
    // window.location.href = 'confirmacion.php?f=' + dateISO + '&h=' + time;
  });

  // Primera renderización
  renderCalendar();
});
