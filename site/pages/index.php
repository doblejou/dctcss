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
    $orders = require __DIR__ . '/../gallery/orders.php';
?>
      <section class="site-hero">
        <div class="dct-container site-hero-grid">
          <div class="dct-stack site-hero-copy">
            <p class="site-eyebrow">dctcss · Framework CSS nativo</p>
            <h1>Del encargo <span>a la interfaz</span></h1>
            <p class="site-hero-lead">Dile a tu agente qué necesita resolver la persona que usará la pantalla. La skill de dctcss le ayuda a decidir qué mostrar primero y qué marcado usar.</p>
            <blockquote class="site-hero-brief">
              <p>«Ayuda al equipo de almacén a desbloquear los pedidos que salen hoy. Muestra qué retiene cada pedido y qué revisar primero.»</p>
            </blockquote>
            <div class="dct-cluster site-hero-actions">
              <a class="dct-button dct-is-primary dct-is-medium dct-is-fullwidth-mobile" href="#uso-con-ia">Instalar la skill</a>
              <a class="dct-button dct-is-medium dct-is-fullwidth-mobile" href="#downloads">Descargar el CSS</a>
            </div>
          </div>

          <section class="site-hero-demo dct-stack" aria-labelledby="sample-title">
            <header class="dct-stack dct-gap-2">
              <p class="dct-meta">Demo con datos de ejemplo</p>
              <h2 class="dct-title" id="sample-title">Pedidos retenidos hoy</h2>
              <p>En orden de salida, con el bloqueo y qué revisar en cada caso.</p>
            </header>
            <ol class="site-order-queue">
<?php foreach ($orders as $order): ?>
              <li>
                <div class="dct-stack dct-gap-1">
                  <div class="dct-cluster dct-justify-between">
                    <h3 class="dct-title">Pedido <?= escape($order['id']) ?></h3>
                    <p class="dct-meta">Sale a las <time datetime="<?= escape($order['deadline']) ?>"><?= escape($order['deadline']) ?></time></p>
                  </div>
                  <p><?= escape($order['blocker']) ?></p>
                  <p><a href="ejemplos.html#ficha-<?= escape($order['id']) ?>"><?= escape($order['action']) ?><span class="dct-sr-only"> del pedido <?= escape($order['id']) ?></span></a></p>
                </div>
              </li>
<?php endforeach; ?>
            </ol>
            <a class="dct-button dct-is-secondary" href="ejemplos.html#comparacion-pedidos">Comparar con el panel de indicadores</a>
          </section>
        </div>
      </section>

      <section class="dct-container site-section site-chapter site-agent" id="uso-con-ia" aria-labelledby="agent-title">
        <div class="dct-stack">
          <h2 class="dct-title" id="agent-title">Instala la skill en tu proyecto</h2>
          <p>Abre tu proyecto en un agente con acceso a la web y permiso de escritura. Pega este mensaje para que instale la skill.</p>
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
        <div class="dct-grid">
<?php foreach ([[$minified, 'Producción', 'CSS minificado recomendado'], [$readable, 'Desarrollo', 'CSS legible para inspección']] as [$artifact, $use, $description]): ?>
          <article class="dct-card">
            <div class="dct-card-body">
              <p class="dct-card-subtitle"><?= escape($use) ?></p>
              <h3 class="dct-card-title"><?= escape($artifact['filename']) ?></h3>
              <p class="dct-card-content"><?= escape($description) ?></p>
              <dl class="dct-stack">
                <div><dt>Versión</dt><dd><?= escape($version) ?></dd></div>
                <div><dt><?= $use === 'Producción' ? 'Tamaño minificado (sin gzip)' : 'Tamaño sin minificar' ?></dt><dd><data value="<?= $artifact['bytes'] ?>"><?= $artifact['bytes'] ?> bytes</data></dd></div>
<?php if ($use === 'Producción'): ?>
                <div><dt>Tamaño minificado con gzip</dt><dd><data value="<?= $artifact['gzipBytes'] ?>"><?= $artifact['gzipBytes'] ?> bytes</data></dd></div>
<?php endif; ?>
              </dl>
              <div class="dct-card-actions dct-cluster"><a class="dct-button" href="downloads/<?= escape($artifact['filename']) ?>" download>Descargar <?= escape($artifact['filename']) ?></a></div>
            </div>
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
          <div><h3>Pantalla completa</h3><a href="ejemplos.html#aplicacion-demo">Aplicación de referencia</a></div>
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
