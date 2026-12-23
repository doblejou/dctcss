<section class="dct-stack dct-gap-3" id="sectores" aria-labelledby="sectores-title">
  <h2 id="sectores-title" class="dct-sr-only">Ejemplos por sector</h2>
  <p class="dct-meta">Datos ficticios · Sin envíos, reservas ni cobros reales</p>
  <noscript>Puedes consultar las opciones y copiar los prompts manualmente. Los resúmenes automáticos requieren JavaScript.</noscript>

  <details class="dct-disclosure" id="restaurante">
    <summary class="dct-disclosure-summary">
      <svg viewBox="0 0 180 100" aria-hidden="true">
        <path fill="#f3b07b" d="M0 0h180v100H0z"/>
        <path fill="#a63722" d="M0 0h45L0 75zm180 25v75h-45z"/>
        <circle cx="90" cy="50" r="61" fill="#fff1d2"/>
        <circle cx="90" cy="50" r="49" fill="none" stroke="#b04629" stroke-width="2"/>
        <g fill="#e84927" stroke="#a63722" stroke-width="2">
          <circle cx="73" cy="45" r="22"/><circle cx="105" cy="60" r="24"/>
        </g>
        <path fill="#365135" d="M92 40Q83 4 52 13q9 28 40 27Q97 7 125 15q-6 26-33 25M83 69Q51 56 48 78q23 10 35-9"/>
        <path fill="#ffc365" d="m105 41 4 13 14-1-11 8 6 13-13-8-12 8 5-13-11-8 14 1z"/>
      </svg>
      <span><small>Restaurante</small>Carta y reserva de mesa</span>
    </summary>
    <div class="dct-disclosure-content dct-stack">
      <article class="dct-card">
        <header class="site-sector-heading">
          <h3>La Higuera</h3>
          <p>Menú del sábado · De 13:00 a 16:00</p>
        </header>
        <div class="dct-card-body dct-grid">
          <div>
            <h4>Menú de temporada · 24 € por persona</h4>
            <dl class="site-menu">
              <dt>Entrante</dt><dd>Tomates asados con albahaca</dd>
              <dt>Principal</dt><dd>Arroz de setas de temporada</dd>
              <dt>Postre</dt><dd>Tarta de limón</dd>
            </dl>
            <details><summary>Alérgenos</summary><p>El postre contiene gluten, huevo y leche.</p></details>
          </div>
          <fieldset class="dct-fieldset" data-preview="Mesa del sábado" data-menu-price="24">
            <legend class="dct-legend">Prepara tu reserva</legend>
            <label class="dct-stack dct-gap-1">Comensales
              <select class="dct-select"><option>2 personas</option><option>3 personas</option><option>4 personas</option></select>
            </label>
            <label class="dct-stack dct-gap-1">Hora de llegada
              <select class="dct-select"><option>13:00</option><option disabled>14:00 · Completo</option><option>14:30</option></select>
            </label>
          </fieldset>
        </div>
      </article>
      <?= code_example('carta', 'Prompt para tu agente', 'Usa la skill de dctcss para crear la web de un restaurante. Presenta el menú, el precio y los alérgenos. Permite elegir comensales y hora, distingue los turnos completos y resume la reserva antes de enviarla. Sin servicio de reservas, muestra solo una simulación.', 'prompt del restaurante') ?>
    </div>
  </details>

  <details class="dct-disclosure" id="tienda">
    <summary class="dct-disclosure-summary">
      <svg viewBox="0 0 180 100" aria-hidden="true">
        <path fill="#f9da79" d="M0 0h180v100H0z"/>
        <g transform="rotate(-16 80 50)">
          <rect x="44" y="12" width="70" height="90" rx="5" fill="#bd7939"/>
          <rect x="44" y="8" width="70" height="90" rx="5" fill="#fff6de"/>
          <rect x="44" y="4" width="70" height="88" rx="5" fill="#28585a"/>
          <path stroke="#7bbbae" stroke-width="3" d="M54 4v88"/>
          <path fill="#fff6de" d="M62 23h41v20H62z"/>
          <path stroke="#28585a" d="M68 30h29m-29 5h19"/>
        </g>
        <g transform="rotate(19 140 50)">
          <path fill="#d45730" d="M133 1h14v80h-14z"/><path fill="#fff6de" d="M133 81h14l-7 16z"/>
          <path stroke="#193939" stroke-width="4" d="M133 12h14m-7 80v5"/>
        </g>
      </svg>
      <span><small>Tienda</small>Productos y cesta</span>
    </summary>
    <div class="dct-disclosure-content dct-stack">
      <article class="dct-card">
        <header class="site-sector-heading">
          <h3>Papel de Agua</h3>
          <p>Papelería de taller · Recogida gratuita en tienda</p>
        </header>
        <div class="dct-card-body dct-stack">
          <fieldset class="dct-fieldset" data-preview="Cesta">
            <legend class="dct-legend">Elige las unidades</legend>
            <?php foreach (['Cuaderno A5' => 12, 'Lápiz de grafito' => 2] as $product => $price): ?>
              <label class="dct-cluster dct-justify-between">
                <?= escape($product) ?> · <?= $price ?> €/ud.
                <select class="dct-select" data-price="<?= $price ?>">
                  <?php foreach (range(0, 5) as $quantity): ?>
                    <option><?= $quantity ?></option>
                  <?php endforeach; ?>
                </select>
              </label>
            <?php endforeach; ?>
          </fieldset>
          <details><summary>Cómo recoger el pedido</summary><p>Revisa la cesta antes de pagar. Recogida de lunes a viernes de 10:00 a 18:00. El pago está desactivado en la demo.</p></details>
        </div>
      </article>
      <?= code_example('cesta', 'Prompt para tu agente', 'Con la skill de dctcss, crea una tienda de papelería. Muestra precio por unidad y cantidades editables. Actualiza el total accesible de la cesta, contempla la cesta vacía y explica la recogida antes del pago. No conectes pagos en la demo.', 'prompt de la tienda') ?>
    </div>
  </details>

  <details class="dct-disclosure" id="saas">
    <summary class="dct-disclosure-summary">
      <svg viewBox="0 0 180 100" aria-hidden="true">
        <path fill="#37306a" d="M0 0h180v100H0z"/>
        <g transform="rotate(-26 90 50)">
          <ellipse cx="90" cy="50" rx="82" ry="28" fill="none" stroke="#c7bbff" stroke-width="2"/>
          <circle cx="90" cy="50" r="33" fill="#b9acff"/>
          <path d="M57 50q33 16 66 0a33 33 0 0 1-66 0" fill="#8973f0"/>
          <circle cx="143" cy="71" r="9" fill="#edff87"/>
          <circle cx="20" cy="35" r="5" fill="#ffb28e"/>
        </g>
      </svg>
      <span><small>SaaS</small>Panel editorial y avisos</span>
    </summary>
    <div class="dct-disclosure-content dct-stack">
      <article class="dct-card" data-dct-density="compact">
        <header class="site-sector-heading">
          <h3>Órbita · Equipo editorial</h3>
          <nav class="dct-cluster" aria-label="Panel editorial"><a href="#revision">Revisión</a><a href="#avisos">Avisos</a></nav>
        </header>
        <div class="dct-card-body dct-grid">
          <section id="revision" class="dct-stack dct-gap-3" data-checklist="revision-count">
            <h4>Publicación del viernes</h4>
            <div hidden>
              <div class="dct-cluster dct-justify-between"><span id="revision-label">Revisiones</span><strong id="revision-count">1 de 3</strong></div>
              <progress class="dct-progress" max="3" value="1" aria-labelledby="revision-label">1 de 3</progress>
            </div>
            <label class="dct-switch"><input type="checkbox" role="switch" checked><span>Portada revisada</span></label>
            <label class="dct-switch"><input type="checkbox" role="switch"><span>Enlaces comprobados</span></label>
            <label class="dct-switch"><input type="checkbox" role="switch"><span>Texto alternativo revisado</span></label>
          </section>
          <fieldset class="dct-fieldset" id="avisos">
            <legend class="dct-legend">Avisos del equipo</legend>
            <label class="dct-switch"><input type="checkbox" role="switch" aria-describedby="avisos-ayuda"><span>Recibir resumen semanal</span></label>
            <p class="dct-help" id="avisos-ayuda">Los cambios solo duran mientras tengas la página abierta.</p>
          </fieldset>
        </div>
      </article>
      <?= code_example('editorial', 'Prompt para tu agente', 'Usa la skill de dctcss para crear un panel SaaS compacto. El equipo editorial necesita revisar la próxima publicación, marcar las comprobaciones y configurar avisos. Enlaza las secciones y deja claro qué cambios se conservan.', 'prompt del panel SaaS') ?>
    </div>
  </details>

  <details class="dct-disclosure" id="agenda">
    <summary class="dct-disclosure-summary">
      <svg viewBox="0 0 180 100" aria-hidden="true">
        <path fill="#aee5ed" d="M0 0h180v100H0z"/>
        <path fill="#5bb5c7" d="M0 100V75l52-58 38 44 43-53 47 60v32z"/>
        <g fill="none" stroke="#103f53" stroke-width="6">
          <circle cx="45" cy="65" r="26"/><circle cx="135" cy="65" r="26"/>
          <path d="M61 21h23m26-6h20"/>
        </g>
        <path d="M72 21 86 65H45l30-34h42L86 65m49 0-25-50" stroke="#fff4ba" stroke-width="5" stroke-linejoin="round" fill="none"/>
      </svg>
      <span><small>Agenda</small>Cita en el taller</span>
    </summary>
    <div class="dct-disclosure-content dct-stack">
      <article class="dct-card">
        <header class="site-sector-heading">
          <h3>Taller de bicicletas Piñón</h3>
          <p>Miércoles · Diagnóstico de 30 minutos</p>
        </header>
        <div class="dct-card-body">
          <fieldset class="dct-fieldset" data-preview="Cita del miércoles">
            <legend class="dct-legend">Elige una hora para traer la bicicleta</legend>
            <div class="dct-cluster site-slots">
              <label><input type="radio" name="hora-taller" value="09:30" checked> 09:30</label>
              <label><input type="radio" name="hora-taller" disabled> 10:00 · Ocupada</label>
              <label><input type="radio" name="hora-taller" value="11:00"> 11:00</label>
            </div>
            <label class="dct-stack dct-gap-1">Motivo de la visita
              <select class="dct-select"><option>Ajuste de frenos</option><option>Revisión de cambios</option></select>
            </label>
          </fieldset>
        </div>
      </article>
      <?= code_example('cita', 'Prompt para tu agente', 'Diseña con la skill de dctcss una agenda de taller para móvil. Indica el día y la duración, permite elegir una hora libre con teclado y seleccionar el motivo. Muestra un resumen editable antes de solicitar la cita. Usa datos de muestra.', 'prompt de la agenda') ?>
    </div>
  </details>

  <details class="dct-disclosure" id="empresa">
    <summary class="dct-disclosure-summary">
      <svg viewBox="0 0 180 100" aria-hidden="true">
        <path fill="#b9cec2" d="M0 0h180v100H0z"/>
        <circle cx="137" cy="24" r="16" fill="#fff5c9"/>
        <path fill="#203932" d="M0 83 180 51v49H0z"/>
        <path fill="#f8edd3" d="M16 100V42L89 9v91z"/>
        <path fill="#b86a4d" d="M89 9 127 32v68H89z"/>
        <path fill="#203932" d="M35 100V63a18 18 0 0 1 36 0v37z"/>
        <path fill="#eed8ac" d="M89 100V67l75-23v56z"/>
        <path fill="#9d593c" d="M103 100V76l47-13v37z"/>
      </svg>
      <span><small>Arquitectura</small>Servicios y primera consulta</span>
    </summary>
    <div class="dct-disclosure-content dct-stack">
      <article class="dct-card">
        <header class="site-sector-heading">
          <h3>Estudio Umbral</h3>
          <p>Rehabilitamos viviendas y locales en edificios históricos.</p>
        </header>
        <div class="dct-card-body dct-grid">
          <div>
            <h4>De la visita al proyecto</h4>
            <ol class="dct-stack dct-gap-2">
              <li>Visita y diagnóstico del edificio.</li>
              <li>Estudio de permisos y plazos.</li>
              <li>Proyecto y presupuesto de obra.</li>
            </ol>
          </div>
          <fieldset class="dct-fieldset" data-preview="Consulta">
            <legend class="dct-legend">Prepara el primer contacto</legend>
            <label class="dct-stack dct-gap-1">Tipo de espacio
              <select class="dct-select"><option>Vivienda</option><option>Local comercial</option></select>
            </label>
            <label class="dct-stack dct-gap-1">Servicio
              <select class="dct-select"><option>Visita técnica</option><option>Proyecto de reforma</option></select>
            </label>
            <p>Contacto de ejemplo: estudio@example.com</p>
          </fieldset>
        </div>
      </article>
      <?= code_example('estudio', 'Prompt para tu agente', 'Usa la skill de dctcss para presentar un estudio de arquitectura. Explica qué rehabilita, las fases del servicio y cómo iniciar una consulta. Permite elegir el tipo de espacio y el servicio antes de contactar. Identifica los datos ficticios.', 'prompt de la web corporativa') ?>
    </div>
  </details>
</section>
