<section class="dct-stack site-gallery-section" id="sectores" aria-labelledby="sectores-title">
  <h2 id="sectores-title">Cinco interfaces por sector</h2>
  <p>Abre una pantalla y prueba sus controles. Todos los datos son ficticios. Las simulaciones se quedan en esta página: no se envían solicitudes ni se realizan cobros.</p>
  <noscript>Puedes consultar las opciones y copiar los prompts manualmente. Los resúmenes automáticos requieren JavaScript.</noscript>

  <details class="dct-disclosure" id="restaurante">
    <summary class="dct-disclosure-summary">Restaurante · Carta y reserva de mesa</summary>
    <div class="dct-disclosure-content dct-stack">
      <article class="dct-card">
        <header class="site-sector-heading">
          <h3>La Higuera</h3>
          <p>Menú del sábado · De 13:00 a 16:00</p>
        </header>
        <div class="dct-card-body dct-grid">
          <div>
            <h4>Menú de temporada · 24 €</h4>
            <p>Tomates asados con albahaca, arroz de setas y tarta de limón.</p>
            <details><summary>Alérgenos</summary><p>El postre contiene gluten, huevo y leche.</p></details>
          </div>
          <fieldset class="dct-fieldset" data-preview="Mesa del sábado">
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
    <summary class="dct-disclosure-summary">Tienda · Productos y cesta</summary>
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
    <summary class="dct-disclosure-summary">SaaS · Panel de equipo y ajustes</summary>
    <div class="dct-disclosure-content dct-stack">
      <article class="dct-card" data-dct-density="compact">
        <header class="site-sector-heading">
          <h3>Órbita · Equipo editorial</h3>
          <nav class="dct-cluster" aria-label="Panel editorial"><a href="#revision">Revisión</a><a href="#avisos">Avisos</a></nav>
        </header>
        <div class="dct-card-body dct-grid">
          <section id="revision">
            <h4>Publicación del viernes</h4>
            <p>Marca las tareas a medida que las revises.</p>
            <label class="dct-switch"><input type="checkbox" role="switch" checked><span>Portada revisada</span></label>
            <label class="dct-switch"><input type="checkbox" role="switch"><span>Enlaces comprobados</span></label>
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
    <summary class="dct-disclosure-summary">Agenda · Disponibilidad y cita</summary>
    <div class="dct-disclosure-content dct-stack">
      <article class="dct-card">
        <header class="site-sector-heading">
          <h3>Taller de bicicletas Piñón</h3>
          <p>Miércoles · Diagnóstico de 30 minutos</p>
        </header>
        <div class="dct-card-body">
          <fieldset class="dct-fieldset" data-preview="Cita del miércoles">
            <legend class="dct-legend">Elige una hora para traer la bicicleta</legend>
            <div class="dct-cluster">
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
    <summary class="dct-disclosure-summary">Web corporativa · Servicios y contacto</summary>
    <div class="dct-disclosure-content dct-stack">
      <article class="dct-card">
        <header class="site-sector-heading">
          <h3>Estudio Umbral</h3>
          <p>Rehabilitamos viviendas y locales en edificios históricos.</p>
        </header>
        <div class="dct-card-body dct-grid">
          <div>
            <h4>De la visita al proyecto</h4>
            <p>Revisamos el estado del edificio, estudiamos los permisos y preparamos el presupuesto de obra.</p>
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
