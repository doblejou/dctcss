<?php

declare(strict_types=1);

$page = [
    'slug' => 'index',
    'title' => 'Framework CSS nativo',
    'description' => 'dctcss es un framework CSS nativo para construir interfaces con HTML. Incluye componentes, layouts y una guía para trabajar con agentes de IA.',
    'index' => [],
    'indexLabel' => '',
];
$page['content'] = static function (string $version, array $build): void {
    $minified = $build['cssMinified'];
    $readable = $build['css'];
?>
      <section class="site-hero">
        <div class="dct-container site-hero-grid">
          <div class="dct-stack site-hero-copy">
            <p class="site-eyebrow">dctcss · v<?= escape($version) ?> · <?= comparison_size($minified['gzipBytes']) ?> con gzip</p>
            <h1>CSS nativo para<br><span>interfaces reales.</span></h1>
            <p class="site-hero-lead">Una sola hoja de estilos para tus páginas, formularios y paneles. Escribe el HTML o usa la skill de dctcss con tu agente de IA.</p>
            <div class="dct-cluster site-hero-actions">
              <a class="dct-button dct-is-primary dct-is-medium dct-is-fullwidth-mobile" href="ejemplos.html">Probar los ejemplos <span aria-hidden="true">→</span></a>
              <a class="dct-button dct-is-medium dct-is-fullwidth-mobile" href="#downloads">Descargar el CSS</a>
            </div>
            <p class="site-hero-note">MIT · Sin JavaScript · <a href="#uso-con-ia">Instalar con IA</a></p>
          </div>

          <article class="dct-card dct-is-elevated site-hero-demo" aria-labelledby="sample-title" data-checklist="atlas-count">
            <div class="dct-card-media">
              <svg viewBox="0 0 640 220" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <defs>
                  <linearGradient id="atlas-sky" x2="90%" y2="100%">
                    <stop stop-color="#103b33"></stop>
                    <stop offset="1" stop-color="#216654"></stop>
                  </linearGradient>
                  <pattern id="atlas-grid" width="32" height="32" patternUnits="userSpaceOnUse">
                    <path d="M32 0H0V32" fill="none" stroke="#8cf2d8" stroke-opacity=".18"></path>
                  </pattern>
                </defs>
                <path fill="url(#atlas-sky)" d="M0 0h640v220H0z"></path>
                <path fill="url(#atlas-grid)" d="M0 0h640v220H0z"></path>
                <g fill="none" stroke="#8cf2d8" stroke-opacity=".32" stroke-width="1.5">
                  <path d="M-50 94C67 21 135 38 218 100s146 55 224-17S600-3 680 38"></path>
                  <path d="M-50 121C67 48 135 65 218 127s146 55 224-17S600 24 680 65"></path>
                  <path d="M-50 148C67 75 135 92 218 154s146 55 224-17S600 51 680 92"></path>
                  <path d="M-50 175C67 102 135 119 218 181s146 55 224-17 158-86 238-45"></path>
                  <path d="M-50 202C67 129 135 146 218 208s146 55 224-17 158-86 238-45"></path>
                </g>
                <path d="m125 165 103-45 102 32 157-83" fill="none" stroke="#071b18" stroke-opacity=".32" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="m125 165 103-45 102 32 157-83" fill="none" stroke="#d8ff6a" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"></path>
                <g fill="#103b33" stroke="#d8ff6a" stroke-width="3">
                  <circle cx="125" cy="165" r="6"></circle>
                  <circle cx="228" cy="120" r="6"></circle>
                  <circle cx="330" cy="152" r="6"></circle>
                  <circle cx="487" cy="69" r="9"></circle>
                  <circle cx="487" cy="69" r="21" fill="none" stroke-opacity=".35" stroke-width="1.5"></circle>
                </g>
                <path d="M487 69V25l40 9-40 12" fill="#d8ff6a" stroke="#d8ff6a" stroke-width="2" stroke-linejoin="round"></path>
              </svg>
            </div>
            <div class="dct-card-body">
              <header class="dct-stack dct-gap-1">
                <div class="dct-cluster dct-justify-between">
                  <p class="dct-card-subtitle">Proyecto de ejemplo</p>
                  <span class="dct-badge dct-is-info">En curso</span>
                </div>
                <h2 class="dct-card-title" id="sample-title">Lanzamiento de Atlas</h2>
                <p class="dct-card-content">Consulta la lista de tareas antes de publicar.</p>
              </header>
              <div class="dct-stack dct-gap-2">
                <div class="dct-cluster dct-justify-between">
                  <span id="atlas-progress-label">Tareas completadas</span>
                  <strong id="atlas-count">2 de 3</strong>
                </div>
                <progress class="dct-progress dct-is-success" max="3" value="2" aria-labelledby="atlas-progress-label">2 de 3</progress>
              </div>
              <details class="dct-disclosure">
                <summary class="dct-disclosure-summary">Ver tareas del lanzamiento</summary>
                <div class="dct-disclosure-content">
                  <div class="dct-stack dct-gap-2">
                    <label class="dct-choice"><input type="checkbox" checked disabled><span>Redactar el contenido</span></label>
                    <label class="dct-choice"><input type="checkbox" checked disabled><span>Preparar las imágenes</span></label>
                    <label class="dct-choice"><input type="checkbox" disabled><span>Revisar la página en móvil</span></label>
                  </div>
                </div>
              </details>
              <a href="ejemplos.html#componentes">Explorar los componentes</a>
            </div>
          </article>
        </div>
      </section>

      <section class="site-practice" aria-labelledby="practice-title">
        <div class="dct-container site-section site-chapter">
          <div class="dct-stack">
            <h2 class="dct-title" id="practice-title">Prueba qué pasa cuando algo falla</h2>
            <p>Una interfaz también tiene que funcionar cuando la consulta tarda, un filtro no devuelve nada o el servidor rechaza un dato.</p>
            <a href="ejemplos.html#casos-de-trabajo">Ver las situaciones de ejemplo</a>
          </div>
          <ol class="site-practice-list">
            <li><a href="ejemplos.html#estados-de-la-cola">Consultar los pedidos retenidos</a><p>Compara la carga, los dos tipos de vacío, el error y la cola con datos.</p></li>
            <li><a href="ejemplos.html#recuperacion-formulario">Corregir un correo rechazado</a><p>Sigue el enlace al campo: lo que ya escribiste sigue ahí.</p></li>
            <li><a href="ejemplos.html#identidad-de-fila">Leer una tabla estrecha</a><p>Desplázala horizontalmente y comprueba a qué pedido pertenece el importe.</p></li>
          </ol>
        </div>
      </section>

      <section class="dct-container site-section site-chapter site-agent" id="uso-con-ia" aria-labelledby="agent-title">
        <div class="dct-stack">
          <h2 class="dct-title" id="agent-title">Prepara a tu agente para construir la pantalla</h2>
          <p>Pega estas instrucciones en un agente con acceso a la web y permiso para escribir en el proyecto.</p>
          <a href="empezar-con-ia.html#encargo">Preparar el primer encargo</a>
        </div>
        <?= agent_install_prompt() ?>
      </section>

      <section class="dct-container site-section site-chapter site-downloads" id="downloads" aria-labelledby="downloads-title">
        <div class="dct-stack">
          <h2 class="dct-title" id="downloads-title">Descarga manual del CSS</h2>
          <p>Elige un solo archivo: minificado para publicar o legible para inspeccionar el CSS.</p>
          <p class="dct-text-muted">Ambos enlaces sirven la <a href="release.json">versión actual</a>. Consulta los <a href="changelog.html">cambios</a> o las <a href="<?= escape(GITHUB_REPOSITORY) ?>/releases">versiones anteriores en GitHub</a>.</p>
        </div>
        <div class="site-download-options">
<?php foreach ([[$minified, 'Producción', 'CSS minificado recomendado'], [$readable, 'Desarrollo', 'CSS legible para inspección']] as [$artifact, $use, $description]): ?>
          <article class="dct-stack">
              <h3><?= escape($artifact['filename']) ?></h3>
              <p><?= escape($description) ?></p>
              <dl>
                <div><dt>Versión</dt><dd><?= escape($version) ?></dd></div>
                <div><dt><?= $use === 'Producción' ? 'Tamaño minificado (sin gzip)' : 'Tamaño sin minificar' ?></dt><dd><data value="<?= $artifact['bytes'] ?>"><?= $artifact['bytes'] ?> bytes</data></dd></div>
<?php if ($use === 'Producción'): ?>
                <div><dt>Tamaño minificado con gzip</dt><dd><data value="<?= $artifact['gzipBytes'] ?>"><?= $artifact['gzipBytes'] ?> bytes</data></dd></div>
<?php endif; ?>
              </dl>
              <div><a class="dct-button<?= $use === 'Producción' ? ' dct-is-primary' : '' ?>" href="downloads/<?= escape($artifact['filename']) ?>" download>Descargar <?= escape($artifact['filename']) ?></a></div>
          </article>
<?php endforeach; ?>
        </div>
      </section>

      <section class="dct-container site-section site-chapter" aria-labelledby="browser-support-title">
        <div class="dct-stack">
          <h2 class="dct-title" id="browser-support-title">Comprueba tus navegadores objetivo</h2>
          <p>Versiones mínimas para dctcss <?= escape($version) ?>.</p>
        </div>
        <div class="dct-stack">
          <dl class="site-browser-list">
<?php foreach ($build['browserMinimums'] as $browser => $minimum): ?>
            <div><dt><?= escape($browser) ?></dt><dd><?= escape($minimum) ?>+</dd></div>
<?php endforeach; ?>
          </dl>
          <p class="dct-text-muted">En Edge y Android WebView cuenta la versión de Chromium; en iOS, la de Safari/WebKit. Internet Explorer no es compatible.</p>
        </div>
      </section>

      <section class="dct-container site-section site-chapter" aria-labelledby="paths-title">
        <div class="dct-stack">
          <h2 class="dct-title" id="paths-title">Explora las interfaces que puedes pedir</h2>
        </div>
        <nav class="site-topic-list" aria-labelledby="paths-title">
          <div><h3>Piezas</h3><a href="ejemplos.html#componentes">Componentes</a><a href="ejemplos.html#formularios">Formularios</a></div>
          <div><h3>Composición</h3><a href="ejemplos.html#diseno-y-navegacion">Diseño y navegación</a><a href="ejemplos.html#patrones">Patrones de interfaz</a></div>
          <div><h3>Pantallas completas</h3><a href="ejemplos.html#administracion">Panel de inventario con filtros y paginación</a><a href="ejemplos.html#aplicacion-demo">Mesa de expediciones</a><a href="ejemplos.html#sectores">Restaurante, tienda, SaaS, agenda y empresa</a></div>
        </nav>
      </section>

      <section class="dct-container site-section site-chapter" aria-labelledby="sizes-title">
        <div class="dct-stack">
          <h2 class="dct-title" id="sizes-title">¿Cuánto pesa el CSS?</h2>
          <p><strong><?= comparison_size($minified['bytes']) ?></strong> minificado · <?= comparison_size($minified['gzipBytes']) ?> con gzip.</p>
          <p class="dct-text-muted">De menor a mayor tamaño minificado sin gzip. 1 KB = 1000 bytes. Gzip usa el nivel 9.</p>
          <p>dctcss se mide en cada build. Última medición del CSS publicado por los demás frameworks: <time datetime="<?= escape($build['benchmarks']['date']) ?>"><?= escape($build['benchmarks']['date']) ?></time>. En Tailwind el tamaño depende del CSS que genere cada proyecto.</p>
        </div>
        <div class="dct-table-wrap" tabindex="0" role="region" aria-label="Comparativa de tamaños CSS minificados">
          <table class="dct-table dct-is-striped dct-is-hoverable site-size-table">
            <caption class="dct-table-caption">CSS completo, sin JavaScript, iconos ni fuentes</caption>
            <thead><tr><th scope="col">Framework</th><th scope="col">Versión</th><th class="dct-is-numeric" scope="col">CSS minificado</th><th class="dct-is-numeric" scope="col">Con gzip</th><th scope="col">Medición</th></tr></thead>
            <tbody>
<?php foreach ($build['benchmarks']['rows'] as $benchmark): ?>
              <tr<?= $benchmark['name'] === 'dctcss' ? ' class="dct-is-selected"' : '' ?>><th scope="row"><?= escape($benchmark['name']) ?></th><td><?= escape($benchmark['version']) ?></td><td class="dct-is-numeric"><?= escape(comparison_size($benchmark['bytes'])) ?></td><td class="dct-is-numeric"><?= escape(comparison_size($benchmark['gzipBytes'])) ?></td><td><?= escape($benchmark['measurement']) ?></td></tr>
<?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>

      <aside class="dct-container dct-message dct-is-warning site-limits" aria-labelledby="limits-title">
        <div class="dct-message-body">
          <h2 class="dct-message-title" id="limits-title">Qué resuelve dctcss</h2>
          <p class="dct-message-content">La hoja de estilos aporta layouts, componentes y temas, sin JavaScript ni dependencias de ejecución. Tu aplicación valida y envía datos, controla estados interactivos y mantiene accesible cada cambio dinámico.</p>
        </div>
      </aside>

<?php
};
return $page;
