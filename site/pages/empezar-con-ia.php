<?php

declare(strict_types=1);

$page = [
    'slug' => 'empezar-con-ia',
    'title' => 'Empezar con IA: instalación y primer ejemplo',
    'description' => 'Instala la skill de dctcss, prepara un encargo a partir de la tarea de quien usará la pantalla y aprende a actualizar tu proyecto.',
    'index' => [
        'trabajar-con-ia' => 'Instalar la skill',
        'encargo' => 'Preparar el primer encargo',
        'comprobar' => 'Comprobar el resultado',
        'ejemplo' => 'Una ayuda en un formulario existente',
        'temas' => 'Claro y oscuro',
        'actualizar-con-ia' => 'Actualizar un proyecto',
    ],
    'indexLabel' => 'En esta página: Empezar con IA',
];
$page['content'] = static function (): void {
?>
<section class="dct-stack" id="trabajar-con-ia" aria-labelledby="trabajar-con-ia-title">
  <h2 id="trabajar-con-ia-title">Instalar la skill</h2>
  <p>Abre tu proyecto y pega este mensaje en tu agente:</p>
  <?= agent_install_prompt() ?>
</section>

<section class="dct-stack" id="encargo" aria-labelledby="encargo-title">
  <h2 id="encargo-title">Preparar el primer encargo</h2>
  <p>Indica quién usa la pantalla, qué necesita consultar y qué debe poder hacer. Si ya existe, señala también qué navegación, estilos y flujos debe conservar el agente.</p>
  <?= code_example(
      'disenar-cola-pedidos',
      'Prompt para una pantalla nueva',
      "Usa la skill de dctcss. Diseña una pantalla para que el equipo de almacén pueda desbloquear los pedidos que salen hoy.\n"
      . "Pon primero los pedidos retenidos en orden de salida e indica el bloqueo y qué revisar en cada caso. Usa los datos del proyecto o identifica los de ejemplo. Si la demo no modifica pedidos, enlaza a las fichas y deja claro qué puede probarse.",
      'encargo de la cola de pedidos'
  ) ?>
  <p><a href="ejemplos.html#comparacion-pedidos">Compara el panel de indicadores con la cola de pedidos</a> para ver cómo cambia la primera decisión del equipo.</p>
</section>

<section class="dct-stack site-guide-check" id="comprobar" aria-labelledby="comprobar-title">
  <h2 id="comprobar-title">Pide una comprobación, no solo una captura</h2>
  <ol class="dct-stack">
    <li><strong>Empieza en móvil.</strong> Abre el primer pedido o corrige el primer campo sin depender del ratón.</li>
    <li><strong>Prueba el camino difícil.</strong> Aplica un filtro sin coincidencias, simula una consulta fallida o abre un formulario rechazado. Comprueba qué puede hacer la persona a continuación.</li>
    <li><strong>Comprueba el marcado activo.</strong> Valida la pantalla renderizada y contrasta enlaces y campos con el original si estás puliendo una vista existente.</li>
  </ol>
  <p><a href="ejemplos.html#casos-de-trabajo">Practica con la cola, el formulario y la tabla</a>.</p>
  <p>Para un <a href="ejemplos.html#administracion">panel de inventario</a>, pide al agente que conserve los filtros al cambiar de página, muestre las cantidades junto al gráfico y deje disponibles los detalles con teclado.</p>
</section>

<section class="dct-stack" id="ejemplo" aria-labelledby="ejemplo-title">
  <h2 id="ejemplo-title">Añadir ayuda a un formulario existente</h2>
  <p>En una pantalla existente, conserva la tarea principal y añade la ayuda donde haga falta.</p>
  <div class="dct-card">
    <div class="dct-card-body">
      <blockquote>Conserva los campos y el flujo de envío del formulario de facturación. Añade junto al número de cliente una ayuda que pueda abrir con el teclado.</blockquote>
      <details class="dct-disclosure">
        <summary class="dct-disclosure-summary">¿Dónde encuentro mi número de cliente?</summary>
        <div class="dct-disclosure-content">
          <p>Lo encontrarás en la primera página de tu factura, junto a la fecha de emisión.</p>
        </div>
      </details>
    </div>
  </div>
</section>

<section class="dct-stack" id="temas" aria-labelledby="temas-title">
  <h2 id="temas-title">Claro y oscuro</h2>
  <div class="dct-card">
    <div class="dct-card-body">
      <div class="dct-grid">
        <article class="dct-card" data-dct-theme="light">
          <div class="dct-card-body">
            <h3 class="dct-card-title">Tema claro</h3>
            <p class="dct-card-content">Entrega prevista para el jueves.</p>
          </div>
        </article>
        <article class="dct-card" data-dct-theme="dark">
          <div class="dct-card-body">
            <h3 class="dct-card-title">Tema oscuro</h3>
            <p class="dct-card-content">Entrega prevista para el jueves.</p>
          </div>
        </article>
      </div>
    </div>
  </div>
</section>

<section class="dct-stack" id="actualizar-con-ia" aria-labelledby="actualizar-con-ia-title">
  <h2 id="actualizar-con-ia-title">Actualizar un proyecto</h2>
  <?= code_example(
      'actualizar-con-agente',
      'Prompt de actualización',
      "Compara la versión de dctcss de mi proyecto con la publicada en dctcss.com/release.json.\n"
      . "Si ya está al día, indícamelo. Si hay una nueva, revisa el historial de cambios y dime si hay incompatibilidades antes de aplicarlas.\n"
      . "Actualiza el CSS y la skill a la misma versión en mi entorno de pruebas, conserva las personalizaciones y ejecuta las comprobaciones del proyecto.\n"
      . "Resume los cambios y el resultado de las pruebas sin desplegar a producción.",
      'prompt de actualización de dctcss'
  ) ?>
</section>
<?php
};
return $page;
