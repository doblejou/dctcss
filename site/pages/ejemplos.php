<?php

declare(strict_types=1);

$page = [
    'slug' => 'ejemplos',
    'title' => 'Ejemplos de interfaces con CSS nativo',
    'description' => 'Compara cómo organizar pedidos y pulir una pantalla de ajustes. Explora componentes, formularios y patrones de interfaz con dctcss.',
    'index' => [
        'casos-de-trabajo' => 'Estados y recuperación',
        'comparacion-pedidos' => 'Del panel a la cola de trabajo',
        'ajustes-pulidos' => 'Pulir una pantalla de ajustes',
        'componentes' => 'Componentes',
        'formularios' => 'Formularios',
        'diseno-y-navegacion' => 'Diseño y navegación',
        'patrones' => 'Patrones de interfaz',
        'aplicacion-demo' => 'Aplicación de referencia',
    ],
    'indexLabel' => 'En esta página: Ejemplos de interfaz',
];
$page['content'] = static function (): void {
    require __DIR__ . '/../gallery/workflows.php';
    require __DIR__ . '/../gallery/order-comparison.php';
    require __DIR__ . '/../gallery/settings-comparison.php';
    require __DIR__ . '/../gallery/components.php';
    require __DIR__ . '/../gallery/forms.php';
?>
<section class="dct-stack dct-gap-6" id="diseno-y-navegacion" aria-labelledby="diseno-y-navegacion-title">
  <h2 id="diseno-y-navegacion-title">Diseño y navegación</h2>
  <p>Organiza el contenido con Grid y Flexbox, ajusta el espaciado y ayuda a orientarse con rutas, pestañas y paginación.</p>
  <?php require __DIR__ . '/../gallery/layout.php'; ?>
  <?php require __DIR__ . '/../gallery/utilities.php'; ?>
  <?php require __DIR__ . '/../gallery/navigation.php'; ?>
</section>

<section class="dct-stack dct-gap-6" id="patrones" aria-labelledby="patrones-title">
<h2 id="patrones-title">Patrones de interfaz</h2>
<p>Combina las piezas en paneles, listas y bloques que se adaptan al espacio. Las composiciones completas están en las recetas que acompañan a la skill.</p>

<section class="dct-stack" id="dashboard" aria-labelledby="dashboard-title">
  <h3 id="dashboard-title">Panel de indicadores</h3>
  <div class="dct-card">
    <div class="dct-card-body">
      <?= inert_html_preview(recipe_code_block('Dashboard básico con KPIs', 'html'), 3) ?>
    </div>
  </div>
</section>

<section class="dct-stack" id="actividad" aria-labelledby="actividad-title">
  <h3 id="actividad-title">Actividad reciente</h3>
  <div class="dct-card">
    <div class="dct-card-body">
      <?= inert_html_preview(recipe_code_block('Lista de actividad', 'html'), 2) ?>
    </div>
  </div>
</section>

<section class="dct-stack" id="resumen-contenedor" aria-labelledby="resumen-contenedor-title">
  <h3 id="resumen-contenedor-title">Seguimiento de pedidos</h3>
  <p>Compara las dos fichas: cuando hay espacio, los datos de entrega se reparten en dos columnas.</p>
  <?= recipe_code_block('Resumen por contenedor', 'html') ?>
</section>

<section class="dct-stack" id="acordeones-exclusivos" aria-labelledby="acordeones-exclusivos-title">
  <h3 id="acordeones-exclusivos-title">Preguntas por tema</h3>
  <p>Abre una pregunta de cada grupo para consultar las dos respuestas a la vez.</p>
  <?= inert_html_preview(recipe_code_block('Acordeones exclusivos por grupo', 'html'), 1) ?>
</section>
</section>
<?php
    require __DIR__ . '/../gallery/application.php';
};
return $page;
