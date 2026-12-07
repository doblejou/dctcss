<?php
$before = recipe_code_block('Ajustes con densidad compacta', 'html');
$before = str_replace('aria-labelledby="compact-settings-title"', 'aria-labelledby="ajustes-antes-title compact-settings-title"', $before);
$after = recipe_code_block('Ajustes: frecuencia junto al resumen', 'html');
$after = str_replace('aria-labelledby="polished-settings-title"', 'aria-labelledby="ajustes-despues-title polished-settings-title"', $after);
?>
<section class="dct-stack dct-gap-6" id="ajustes-pulidos" aria-labelledby="ajustes-pulidos-title">
  <h2 id="ajustes-pulidos-title">Pulir una pantalla de ajustes</h2>
  <p>Partimos de la receta de ajustes de notificación. Prueba los mismos controles en las dos vistas. El guardado está deshabilitado en esta demostración; en la aplicación ambas versiones envían los mismos campos a la misma ruta.</p>

  <div class="dct-grid">
    <section class="dct-stack" aria-labelledby="ajustes-antes-title">
      <h3 id="ajustes-antes-title">Antes: frecuencia sin contexto</h3>
      <?= inert_html_preview(str_replace('type="submit"', 'type="button" disabled', $before), 2) ?>
      <a href="#ajustes-que-cambia">Qué cambia cada opción</a>
    </section>
    <section class="dct-stack" aria-labelledby="ajustes-despues-title">
      <h3 id="ajustes-despues-title">Después: frecuencia junto al resumen</h3>
      <?= inert_html_preview(str_replace('type="submit"', 'type="button" disabled', $after), 2) ?>
      <a href="#ajustes-que-cambia">Qué cambia cada opción</a>
    </section>
  </div>

  <section class="dct-stack" aria-labelledby="ajustes-que-cambia">
    <h3 id="ajustes-que-cambia" tabindex="-1">Qué cambia cada opción</h3>
    <p>La frecuencia diaria o semanal solo afecta al resumen por correo. Los avisos en el navegador son una preferencia independiente.</p>
  </section>
</section>
