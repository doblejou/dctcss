<section class="dct-stack site-gallery-section" id="administracion" aria-labelledby="stock-heading">
  <header class="dct-stack dct-gap-2">
    <h2 class="dct-title" id="stock-heading">Panel de inventario</h2>
    <p class="dct-subtitle">Prepara la reposición del almacén. Abre cada artículo para localizarlo en su pasillo.</p>
    <p class="dct-meta">Datos de ejemplo. Los indicadores resumen todo el almacén. El seguimiento se conserva hasta recargar la página.</p>
    <noscript>Se muestran los cinco artículos. El filtrado, el seguimiento y la paginación de esta demostración requieren JavaScript.</noscript>
  </header>
  <?= recipe_code_block('Panel de administración', 'html') ?>
  <h3>Selección de almacenes</h3>
  <p>Prueba la selección múltiple con la barra espaciadora. Estas opciones son independientes de la tabla.</p>
  <fieldset class="dct-fieldset">
    <legend class="dct-legend">Ubicaciones</legend>
    <div class="dct-cluster dct-justify-center">
      <label class="dct-choice dct-is-chip"><input type="checkbox" checked>Central</label>
      <label class="dct-choice dct-is-chip"><input type="checkbox">Norte</label>
      <label class="dct-choice dct-is-chip"><input type="checkbox" disabled>Sur (en obras)</label>
    </div>
  </fieldset>
  <?= code_example('inventario-prompt', 'Prompt', 'Crea un panel de inventario con dctcss. Enlaza la cifra de artículos agotados con la lista de compra. Incluye una distribución con leyenda textual, filtros por nombre y disponibilidad, detalles de ubicación y paginación que conserve los filtros. Comprueba el teclado y el ancho móvil.', 'el prompt del panel de inventario') ?>
</section>
