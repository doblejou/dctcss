<?php

declare(strict_types=1);

$page = [
    'slug' => 'ejemplos',
    'title' => 'Ejemplos de interfaz',
    'description' => 'Prueba el panel de inventario, los filtros, la tabla paginada, una reserva y otras interfaces de dctcss. Copia los prompts para tu agente.',
    'index' => [
        'sectores' => 'Ejemplos por sector',
        'aplicacion-demo' => 'Mesa de expediciones',
        'casos-de-trabajo' => 'Estados y recuperación',
        'comparacion-pedidos' => 'Dos formas de ordenar una cola',
        'ajustes-pulidos' => 'Antes y después: ajustes',
        'componentes' => 'Componentes',
        'formularios' => 'Formularios',
        'diseno-y-navegacion' => 'Layout y navegación',
        'patrones' => 'Composiciones reutilizables',
        'administracion' => 'Panel de inventario',
    ],
    'indexLabel' => 'En esta página: ejemplos de interfaz',
];
$page['intro'] = static function (): void
{
?>
  <p class="dct-subtitle">Elige una pantalla, prueba sus controles y copia el prompt para adaptarla con tu agente.</p>
<?php
};
$page['content'] = static function (): void {
    require __DIR__ . '/../gallery/sectors.php';
    require __DIR__ . '/../gallery/application.php';
    require __DIR__ . '/../gallery/workflows.php';
    require __DIR__ . '/../gallery/order-comparison.php';
    require __DIR__ . '/../gallery/settings-comparison.php';
    require __DIR__ . '/../gallery/components.php';
    require __DIR__ . '/../gallery/forms.php';
?>
<section class="dct-stack dct-gap-6 site-gallery-section" id="diseno-y-navegacion" aria-labelledby="diseno-y-navegacion-title">
  <header class="dct-stack dct-gap-2">
    <h2 class="dct-title" id="diseno-y-navegacion-title">Diseño y navegación</h2>
    <p class="dct-subtitle">Organiza el contenido con Grid y Flexbox, ajusta el espaciado y ayuda a orientarse con rutas, pestañas y paginación.</p>
  </header>
  <?php require __DIR__ . '/../gallery/layout.php'; ?>
  <?php require __DIR__ . '/../gallery/utilities.php'; ?>
  <?php require __DIR__ . '/../gallery/navigation.php'; ?>
</section>

<section class="dct-stack dct-gap-6 site-gallery-section" id="patrones" aria-labelledby="patrones-title">
<header class="dct-stack dct-gap-2">
  <h2 class="dct-title" id="patrones-title">Composiciones reutilizables</h2>
  <p class="dct-subtitle">Combina las piezas en paneles, listas y bloques que se adaptan al espacio. Las composiciones completas están en las recetas que acompañan a la skill.</p>
</header>

<section class="dct-stack" id="dashboard" aria-labelledby="dashboard-title">
  <h3 id="dashboard-title">Panel de indicadores</h3>
  <div class="dct-card site-gallery-dashboard">
    <div class="dct-card-body">
      <?= inert_html_preview(recipe_code_block('Dashboard básico con KPIs', 'html'), 3) ?>
    </div>
  </div>
</section>

<section class="dct-stack" id="actividad" aria-labelledby="actividad-title">
  <h3 id="actividad-title">Registro cronológico</h3>
  <?= inert_html_preview(recipe_code_block('Lista de actividad', 'html'), 2) ?>
</section>

<section class="dct-stack" id="resumen-contenedor" aria-labelledby="resumen-contenedor-title">
  <h3 id="resumen-contenedor-title">Seguimiento de pedidos</h3>
  <p class="dct-mb-0">Compara las dos fichas: cuando hay espacio, los datos de entrega se reparten en dos columnas.</p>
  <?= recipe_code_block('Resumen por contenedor', 'html') ?>
</section>

<section class="dct-stack" id="acordeones-exclusivos" aria-labelledby="acordeones-exclusivos-title">
  <h3 id="acordeones-exclusivos-title">Preguntas por tema</h3>
  <p class="dct-mb-0">Abre una pregunta de cada grupo para consultar las dos respuestas a la vez.</p>
  <?= inert_html_preview(recipe_code_block('Acordeones exclusivos por grupo', 'html'), 1) ?>
</section>
</section>
<?php
    require __DIR__ . '/../gallery/inventory.php';
};
return $page;
