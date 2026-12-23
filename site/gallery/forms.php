<section class="dct-stack dct-gap-6 site-gallery-section" id="formularios" aria-labelledby="formularios-title">
<header class="dct-stack dct-gap-2">
  <h2 class="dct-title" id="formularios-title">Formularios</h2>
  <p class="dct-subtitle">Prueba campos, opciones y mensajes de validación. Puedes rellenar y limpiar el formulario de contacto; el envío está desactivado.</p>
</header>

<div class="dct-grid site-gallery-fields">
<section class="dct-stack" id="controles" aria-labelledby="controles-title">
  <h3 id="controles-title">Datos del perfil</h3>
  <div class="dct-card site-gallery-form">
    <div class="dct-card-body">
      <div class="dct-stack">
        <div class="dct-field">
          <label class="dct-label" for="control-email">Correo electrónico</label>
          <input class="dct-input" id="control-email" name="email" type="email" autocomplete="email" placeholder="nombre@ejemplo.com">
        </div>
        <div class="dct-field">
          <label class="dct-label" for="control-bio">Presentación</label>
          <textarea class="dct-textarea" id="control-bio" name="bio" rows="4" maxlength="500" aria-describedby="control-bio-help"></textarea>
          <p class="dct-help" id="control-bio-help">Máximo 500 caracteres.</p>
        </div>
        <div class="dct-field">
          <label class="dct-label" for="control-country">País</label>
          <select class="dct-select" id="control-country" name="country">
            <option value="">Selecciona un país</option>
            <option value="es">España</option>
            <option value="mx">México</option>
          </select>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="dct-stack" id="elecciones" aria-labelledby="elecciones-title">
  <h3 id="elecciones-title">Preferencias de correo</h3>
  <div class="dct-card site-gallery-form">
    <div class="dct-card-body">
      <div class="dct-stack">
        <label class="dct-choice">
          <input name="updates" type="checkbox">
          <span>Recibir novedades del producto</span>
        </label>
        <fieldset class="dct-fieldset">
          <legend class="dct-legend">Frecuencia del resumen</legend>
          <label class="dct-choice">
            <input name="frequency" type="radio" value="daily">
            <span>Diario</span>
          </label>
          <label class="dct-choice">
            <input name="frequency" type="radio" value="weekly" checked>
            <span>Semanal</span>
          </label>
        </fieldset>
      </div>
    </div>
  </div>
</section>

</div>
<section class="dct-stack" id="validacion" aria-labelledby="validacion-title">
  <h3 id="validacion-title">Mensajes de validación</h3>
  <div class="dct-card">
    <div class="dct-card-body">
      <div class="dct-field-group">
        <div class="dct-field dct-is-error">
          <label class="dct-label" for="validation-email">Correo electrónico</label>
          <input class="dct-input" id="validation-email" name="email" type="email" value="correo-invalido" readonly aria-invalid="true" aria-describedby="validation-email-error">
          <p class="dct-help" id="validation-email-error" role="status">Introduce una dirección de correo válida.</p>
        </div>
        <div class="dct-field dct-is-success">
          <label class="dct-label" for="validation-user">Nombre de usuario</label>
          <input class="dct-input" id="validation-user" name="username" type="text" value="dct-user" pattern="[a-zA-Z0-9_\-]{3,20}" readonly aria-describedby="validation-user-success">
          <p class="dct-help" id="validation-user-success" role="status">Formato válido.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="dct-stack" id="formulario-completo" aria-labelledby="formulario-completo-title">
  <h3 id="formulario-completo-title">Formulario de contacto</h3>
  <a href="#recuperacion-formulario">Ver cómo se conserva la solicitud si falla el envío</a>
  <div class="dct-card">
    <div class="dct-card-body">
      <?= str_replace(
          ['<form action="/contacto" method="post">', 'type="submit"'],
          ['<form>', 'type="submit" disabled'],
          recipe_code_block('Formulario completo', 'html')
      ) ?>
    </div>
  </div>
</section>
</section>
