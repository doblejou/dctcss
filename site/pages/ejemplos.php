<?php

declare(strict_types=1);

$page = [
    'slug' => 'ejemplos',
    'title' => 'dctcss en acción',
    'description' => 'Recorre una mesa de expediciones hecha con dctcss: abre una ficha desde la cola, revisa un bloqueo y explora los patrones que componen la interfaz.',
    'index' => [
        'aplicacion-demo' => 'Mesa de expediciones',
        'sectores' => 'Cinco interfaces por sector',
        'casos-de-trabajo' => 'Estados y recuperación',
        'comparacion-pedidos' => 'Dos formas de ordenar una cola',
        'ajustes-pulidos' => 'Antes y después: ajustes',
        'componentes' => 'Componentes',
        'formularios' => 'Formularios',
        'diseno-y-navegacion' => 'Layout y navegación',
        'patrones' => 'Composiciones reutilizables',
    ],
    'indexLabel' => 'En esta página: dctcss en acción',
];
$page['intro'] = static function (): void
{
?>
  <p class="dct-subtitle">El pedido DCT-1043 está retenido: almacén debe confirmar el inventario antes de las 15:20. Explora cómo se resuelve en una interfaz hecha con dctcss.</p>
  <div class="dct-cluster">
    <a class="dct-button dct-is-primary dct-is-hover-elevated" href="#application-orders">Ver la cola</a>
    <a class="dct-button" href="#application-detail">Abrir DCT-1043</a>
    <a href="#sectores">Explorar otras interfaces</a>
  </div>
<?php
};
$page['content'] = static function (): void {
    require __DIR__ . '/../gallery/application.php';
    require __DIR__ . '/../gallery/sectors.php';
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
};
return $page;
