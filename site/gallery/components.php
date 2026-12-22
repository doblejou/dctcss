<section class="dct-stack dct-gap-6 site-gallery-section" id="componentes" aria-labelledby="componentes-title">
<header class="dct-stack dct-gap-2">
  <h2 class="dct-title" id="componentes-title">Componentes</h2>
  <p class="dct-subtitle">Abre los desplegables y, con JavaScript, prueba el diálogo de confirmación. Los botones desactivados solo muestran estilos.</p>
</header>

<section class="dct-stack" id="button" aria-labelledby="button-title">
  <h3 id="button-title">Acciones</h3>
  <div class="dct-card">
    <div class="dct-card-body">
      <div class="dct-cluster">
        <button class="dct-button" type="button" disabled>Cancelar</button>
        <button class="dct-button dct-is-primary" type="button" disabled>Guardar</button>
        <button class="dct-button dct-is-secondary" type="button" disabled>Vista previa</button>
        <button class="dct-button dct-is-danger" type="button" disabled>Eliminar</button>
      </div>
    </div>
  </div>
</section>

<section class="dct-stack" id="card" aria-labelledby="card-title">
  <h3 id="card-title">Tarjeta de proyecto</h3>
  <article class="dct-card dct-is-elevated site-gallery-project">
    <figure class="dct-card-media">
      <svg viewBox="0 0 640 360" role="img" aria-label="Panel del proyecto Atlas">
        <rect width="640" height="360" fill="#10201d"></rect>
        <rect x="55" y="50" width="530" height="260" rx="18" fill="#78e2cd"></rect>
        <path d="M100 245l90-80 75 48 105-110 170 142" fill="none" stroke="#10201d" stroke-width="18"></path>
      </svg>
    </figure>
    <div class="dct-card-body">
      <header class="dct-stack dct-gap-1">
        <p class="dct-card-subtitle">Proyecto activo</p>
        <h4 class="dct-card-title">Atlas</h4>
      </header>
      <p class="dct-card-content">Panel de seguimiento para el equipo de operaciones.</p>
      <div class="dct-cluster dct-card-actions">
        <a class="dct-button dct-is-primary" href="#aplicacion-demo">Ver el panel de muestra</a>
        <button class="dct-button" type="button" disabled>Archivar</button>
      </div>
    </div>
  </article>
</section>

<section class="dct-stack" id="detail-list" aria-labelledby="detail-list-title">
  <h3 id="detail-list-title">Ficha de factura</h3>
  <div class="dct-card" data-dct-density="compact">
    <div class="dct-card-body">
      <?= recipe_code_block('Lista compacta de pares', 'html') ?>
    </div>
  </div>
  <details class="dct-disclosure">
    <summary class="dct-disclosure-summary">Ver el HTML de la ficha</summary>
    <div class="dct-disclosure-content">
      <?= code_example('factura-pares', 'HTML', recipe_code_block('Lista compacta de pares', 'html'), 'el HTML de la ficha de factura') ?>
    </div>
  </details>
</section>

<section class="dct-stack" id="badge" aria-labelledby="badge-title">
  <h3 id="badge-title">Estados de un proyecto</h3>
  <div class="dct-card">
    <div class="dct-card-body">
      <div class="dct-cluster">
        <span class="dct-badge">Borrador</span>
        <span class="dct-badge dct-is-info">Informativo</span>
        <span class="dct-badge dct-is-success">Completado</span>
        <span class="dct-badge dct-is-warning">Pendiente</span>
        <span class="dct-badge dct-is-danger">Bloqueado</span>
      </div>
    </div>
  </div>
</section>

<section class="dct-stack" id="progress" aria-labelledby="progress-title">
  <h3 id="progress-title">Indicadores de progreso</h3>
  <div class="dct-card">
    <div class="dct-card-body dct-gap-4">
      <div class="dct-stack dct-gap-2">
        <label class="dct-label dct-cluster dct-justify-between" id="progress-base-label" for="progress-base">Importación <span class="dct-badge" aria-hidden="true">25 %</span></label>
        <progress class="dct-progress" id="progress-base" max="100" value="25" aria-labelledby="progress-base-label">25 %</progress>
      </div>
      <div class="dct-stack dct-gap-2">
        <label class="dct-label dct-cluster dct-justify-between" id="progress-info-label" for="progress-info">Análisis <span class="dct-badge dct-is-info" aria-hidden="true">45 %</span></label>
        <progress class="dct-progress dct-is-info" id="progress-info" max="100" value="45" aria-labelledby="progress-info-label">45 %</progress>
      </div>
      <div class="dct-stack dct-gap-2">
        <label class="dct-label dct-cluster dct-justify-between" id="progress-success-label" for="progress-success">Completado <span class="dct-badge dct-is-success" aria-hidden="true">100 %</span></label>
        <progress class="dct-progress dct-is-success" id="progress-success" max="100" value="100" aria-labelledby="progress-success-label">100 %</progress>
      </div>
      <div class="dct-stack dct-gap-2">
        <label class="dct-label dct-cluster dct-justify-between" id="progress-warning-label" for="progress-warning">Cuota utilizada <span class="dct-badge dct-is-warning" aria-hidden="true">75 %</span></label>
        <progress class="dct-progress dct-is-warning" id="progress-warning" max="100" value="75" aria-labelledby="progress-warning-label">75 %</progress>
      </div>
      <div class="dct-stack dct-gap-2">
        <label class="dct-label dct-cluster dct-justify-between" id="progress-danger-label" for="progress-danger">Límite utilizado <span class="dct-badge dct-is-danger" aria-hidden="true">92 %</span></label>
        <progress class="dct-progress dct-is-danger" id="progress-danger" max="100" value="92" aria-labelledby="progress-danger-label">92 %</progress>
      </div>
    </div>
  </div>
</section>

<section class="dct-stack" id="accordion" aria-labelledby="accordion-title">
  <h3 id="accordion-title">Paneles desplegables</h3>
  <div class="dct-card">
    <div class="dct-card-body">
      <div class="dct-accordion">
        <details class="dct-disclosure" open>
          <summary class="dct-disclosure-summary">Requisitos</summary>
          <div class="dct-disclosure-content">
            <p>Necesitas permisos de administración y una copia reciente.</p>
          </div>
        </details>
        <details class="dct-disclosure">
          <summary class="dct-disclosure-summary">Proceso</summary>
          <div class="dct-disclosure-content">
            <p>Ejecuta las comprobaciones antes de publicar.</p>
          </div>
        </details>
      </div>
    </div>
  </div>
</section>

<section class="dct-stack" id="dialog" aria-labelledby="dialog-title">
  <h3 id="dialog-title">Confirmación</h3>
  <div class="dct-card">
    <div class="dct-card-body">
      <button hidden class="dct-button dct-is-danger" type="button" aria-haspopup="dialog" aria-controls="confirm-dialog">Eliminar proyecto</button>
      <noscript>Activa JavaScript para probar la confirmación. No se eliminará ningún proyecto.</noscript>
    </div>
  </div>
</section>

<dialog class="dct-dialog" id="confirm-dialog" aria-labelledby="confirm-dialog-title">
  <header class="dct-dialog-header">
    <h3 class="dct-dialog-title" id="confirm-dialog-title">Confirmar eliminación</h3>
  </header>
  <div class="dct-dialog-body">
    <p>Esta es una demostración. No se eliminará ningún proyecto.</p>
  </div>
  <form class="dct-dialog-actions" method="dialog">
    <button class="dct-button" type="submit" value="cancel">Cancelar</button>
    <button class="dct-button dct-is-danger" type="submit" value="confirm">Eliminar</button>
  </form>
</dialog>
</section>
