<section class="dct-stack site-workflows" id="casos-de-trabajo" aria-labelledby="casos-de-trabajo-title">
  <h2 id="casos-de-trabajo-title">Qué pasa cuando el trabajo se interrumpe</h2>
  <p>Explora tres situaciones de una aplicación de ejemplo. Las muestras no consultan pedidos ni envían solicitudes.</p>
  <div class="site-workflow-grid">
    <section class="dct-stack" id="estados-de-la-cola" aria-labelledby="estados-cola-title">
      <h3 id="estados-cola-title">La misma cola, cinco muestras</h3>
      <p>Son cuatro estados: carga, datos, error y vacío. Compara los dos motivos por los que la cola puede quedar vacía.</p>
      <div class="dct-stack">
        <?= recipe_code_block('Cola de pedidos: cuatro estados', 'html') ?>
      </div>
    </section>
    <section class="dct-stack" id="recuperacion-formulario" aria-labelledby="recuperacion-title">
      <h3 id="recuperacion-title">Corregir sin volver a empezar</h3>
      <p>El servidor rechazó el correo del <a href="#formulario-completo">formulario de contacto</a>. Sigue el enlace del error: el nombre, el motivo y el mensaje siguen en su sitio. La muestra no permite enviar datos.</p>
      <div class="dct-card site-recovery-preview">
        <div class="dct-card-body">
          <?= inert_form_preview(str_replace(
              ['type="submit"', '<h3 id="contact-error-title"', '</h3>'],
              ['type="button" disabled', '<p id="contact-error-title"', '</p>'],
              recipe_code_block('Formulario que conserva los valores al fallar', 'html')
          )) ?>
        </div>
      </div>
    </section>
  </div>
  <section class="dct-stack" id="identidad-de-fila" aria-labelledby="identidad-title">
    <h3 id="identidad-title">Qué pedido estás leyendo</h3>
    <p>Desplaza la tabla para ver el importe. Cuando hay espacio para fijar el identificador, el enlace al pedido sigue a la vista.</p>
    <?= recipe_code_block('Tabla móvil con identidad de fila', 'html') ?>
  </section>
</section>
