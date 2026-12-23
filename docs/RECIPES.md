# Recetas dctcss 1.8.0

Toda API dctcss usada en estas recetas pertenece al inventario estable. Algunas composiciones incluyen CSS o JavaScript de aplicación identificado expresamente y sin prefijo `dct-`. Los atributos HTML ordinarios como `type`, `name`, `autocomplete`, `action` o `accept` siguen siendo necesarios cuando la semántica y la aplicación los requieran; el inventario de atributos del manifiesto no es una lista blanca de HTML.

Las clases `app-*` de las recetas siguientes pertenecen a la aplicación y no son API estable de dctcss. Copia también su CSS cuando adaptes una composición.

Para consultar un contrato concreto, salta a [layout](#referencia-de-layout),
[componentes](#referencia-de-componentes), [formularios](#referencia-de-formularios),
[navegación](#referencia-de-navegación) o [utilidades](#referencia-de-utilidades).
También tienes la referencia de [tokens, temas y densidad](#referencia-de-tokens-temas-y-densidad)
y la de [atributos estables](#referencia-de-atributos-estables).

## Formulario completo

Junta nombre y correo cuando haya ancho; deja el mensaje a todo el ancho.
El separador marca el final del formulario y el botón principal destaca sobre
la acción de limpiar. La aplicación procesa el envío y valida de nuevo los datos
en el servidor. Consulta [el mismo formulario después de un error](#formulario-que-conserva-los-valores-al-fallar).

```html
<form action="/contacto" method="post">
  <fieldset class="dct-fieldset dct-gap-5 app-contact-fields">
    <legend class="dct-legend">Solicitud de contacto</legend>
    <div class="dct-field-group">
      <div class="dct-field">
        <label class="dct-label" for="contact-name">Nombre</label>
        <input class="dct-input" id="contact-name" name="name" type="text" autocomplete="name" required>
      </div>
      <div class="dct-field">
        <label class="dct-label" for="contact-email">Correo electrónico</label>
        <input class="dct-input" id="contact-email" name="email" type="email" autocomplete="email" required aria-describedby="contact-email-help">
        <p class="dct-help" id="contact-email-help">Usaremos este correo para responderte.</p>
      </div>
    </div>
    <div class="dct-field">
      <label class="dct-label" for="contact-topic">Motivo</label>
      <select class="dct-select" id="contact-topic" name="topic" required>
        <option value="">Selecciona un motivo</option>
        <option value="support">Soporte</option>
        <option value="sales">Ventas</option>
      </select>
    </div>
    <div class="dct-field">
      <label class="dct-label" for="contact-message">Mensaje</label>
      <textarea class="dct-textarea" id="contact-message" name="message" rows="5" required aria-describedby="contact-message-help"></textarea>
      <p class="dct-help" id="contact-message-help">No incluyas información sensible.</p>
    </div>
    <label class="dct-choice">
      <input name="terms" type="checkbox" required>
      <span>Acepto las condiciones de contacto.</span>
    </label>
    <div class="dct-cluster app-contact-actions">
      <button class="dct-button dct-is-primary" type="submit">Enviar solicitud</button>
      <button class="dct-button app-button-soft" type="reset">Limpiar</button>
    </div>
  </fieldset>
</form>
```

```css
.app-contact-fields
{
  inline-size: 100%;
  margin-inline: auto;
  max-inline-size: 42rem;
}

.app-contact-actions
{
  border-block-start: 1px solid var(--dct-color-border-subtle);
  padding-block-start: var(--dct-space-4);
}

.app-button-soft
{
  background-color: var(--dct-color-accent-soft);
  border-color: transparent;
  color: var(--dct-color-accent);
}

@media (hover: hover)
{
  .app-button-soft:hover:not(:disabled)
  {
    background-color: var(--dct-color-surface-hover);
    border-color: var(--dct-color-accent);
  }
}
```

Para mostrar un error, aplica `.dct-is-error` al `.dct-field` y sincroniza en el control `aria-invalid="true"`, `aria-describedby` y un `.dct-help` visible con el id referenciado.

## Tabla responsive

El wrapper conserva acceso por teclado cuando la tabla necesita desplazamiento horizontal. La aplicación es responsable de ordenar, paginar o seleccionar datos.

Si el estado afecta solo a una celda, usa una `.dct-badge` con texto en lugar
de teñir toda la fila. Reserva `.dct-is-selected` para una selección real.

Conserva `--dct-table-min` (40rem por defecto) salvo que hayas validado otro mínimo con tus datos y texto ampliado. `overflow-x: auto` permite desplazamiento cuando el contenido necesita más anchura; no crea anchura por sí mismo. En ancestros Grid/Flex, permite que el área de contenido se contraiga (`min-inline-size: 0` o pistas `minmax(0, 1fr)`) para que el scroll quede dentro del wrapper.

Evita aplicar `overflow-wrap: anywhere` globalmente: limítalo a descripciones, URLs o texto libre. Los encabezados y `.dct-is-numeric` evitan cortes dentro de palabras, pero permiten saltos entre palabras; esta última clase alinea cifras y no declara que todo el contenido sea indivisible (puede incluir «128 EUR, completado»). Para mantener juntos importe, signo y moneda, usa esta clase de aplicación solo en esos valores; no impongas nowrap a toda la tabla.

```css
.app-amount { white-space: nowrap; }
```

Los badges son etiquetas breves de una sola línea. Un badge largo aumenta la anchura intrínseca de la tabla y queda accesible mediante scroll. Fuera de ella, reserva espacio, proporciona desplazamiento local o muestra el texto largo como texto normal; no lo recortes ni lo conviertas en una etiqueta multilínea comprimida. Estados de varias palabras sin badge pueden ajustarse normalmente.

```html
<div class="dct-table-wrap dct-is-elevated" tabindex="0" role="region" aria-labelledby="orders-caption">
  <table class="dct-table dct-is-striped dct-is-hoverable">
    <caption class="dct-table-caption" id="orders-caption">Pedidos recientes</caption>
    <thead>
      <tr>
        <th scope="col">Pedido</th>
        <th scope="col">Cliente</th>
        <th class="dct-is-numeric" scope="col">Importe</th>
        <th scope="col">Estado</th>
      </tr>
    </thead>
    <tbody>
      <tr class="dct-is-success">
        <th scope="row">DCT-1042</th>
        <td>Ada Lovelace</td>
        <td class="dct-is-numeric app-amount">999.999.999,99 EUR</td>
        <td><span class="dct-badge dct-is-success">Activo</span></td>
      </tr>
      <tr class="dct-is-warning">
        <th scope="row">DCT-1043</th>
        <td>Grace Hopper</td>
        <td class="dct-is-numeric app-amount">-84.500,50 EUR</td>
        <td>Pendiente de pago</td>
      </tr>
    </tbody>
  </table>
</div>
```

## Lista compacta de pares

Usa `dl.dct-detail-list` para los datos de una ficha. Cada `div.dct-detail-pair`
es hijo directo de la lista y contiene un `dt` seguido de su `dd`. La etiqueta
queda encima del valor; los pares pasan juntos a la siguiente fila cuando falta
espacio. Los textos largos, como el correo del ejemplo, se parten si lo necesitan.

```html
<dl class="dct-detail-list">
  <div class="dct-detail-pair">
    <dt>Estado</dt>
    <dd>Pendiente</dd>
  </div>
  <div class="dct-detail-pair">
    <dt>Importe</dt>
    <dd>128,00 €</dd>
  </div>
  <div class="dct-detail-pair">
    <dt>Vencimiento</dt>
    <dd>14 de agosto</dd>
  </div>
  <div class="dct-detail-pair">
    <dt>Correo</dt>
    <dd>consultasdefacturacionyequipodeoperaciones@example.com</dd>
  </div>
</dl>
```

Puedes pegar el ejemplo dentro de `.dct-card-body` o usarlo por sí solo con
dctcss. Hereda la paleta del tema; añade `data-dct-density="compact"` a la lista
o a su contenedor para reducir la separación entre pares.

## Navbar interactiva

El menú queda visible sin JavaScript. La mejora progresiva lo colapsa en un viewport estrecho y mantiene `hidden` y `aria-expanded` sincronizados al iniciar, activar y cambiar de breakpoint.

```html
<nav class="dct-navbar dct-is-inverse" aria-label="Navegación principal">
  <a class="dct-navbar-brand" href="/">Producto</a>
  <button class="dct-button dct-navbar-toggle" type="button" hidden aria-expanded="true" aria-controls="main-menu">Menú</button>
  <div class="dct-navbar-menu" id="main-menu">
    <a class="dct-navbar-item" href="/dashboard" aria-current="page">Dashboard</a>
    <a class="dct-navbar-item" href="/proyectos">Proyectos</a>
    <div class="dct-navbar-actions">
      <a class="dct-button dct-is-primary dct-is-small" href="/proyectos/nuevo">Crear proyecto</a>
    </div>
  </div>
</nav>
<script>
  const desktopNavbar = window.matchMedia("(min-width: 64rem)");

  document.querySelectorAll(".dct-navbar-toggle").forEach((toggle) => {
    const menu = document.getElementById(toggle.getAttribute("aria-controls"));
    if (!menu) return;

    function setExpanded(expanded) {
      menu.hidden = !expanded;
      toggle.setAttribute("aria-expanded", String(expanded));
    }

    function syncNavbar() {
      toggle.hidden = desktopNavbar.matches;
      setExpanded(desktopNavbar.matches);
    }

    toggle.addEventListener("click", () => {
      if (!desktopNavbar.matches) setExpanded(menu.hidden);
    });
    desktopNavbar.addEventListener("change", syncNavbar);
    syncNavbar();
  });
</script>
```

## Confirmación con diálogo

La aplicación abre el diálogo, procesa `returnValue`, ejecuta la acción confirmada y devuelve el foco al disparador. Restablece `returnValue` antes de abrir: al cerrar con Escape, el navegador puede conservar el valor anterior.

```html
<button class="dct-button dct-is-danger" id="delete-project" type="button">Eliminar proyecto</button>
<dialog class="dct-dialog" id="delete-dialog" aria-labelledby="delete-title">
  <header class="dct-dialog-header">
    <h2 class="dct-dialog-title" id="delete-title">Eliminar proyecto</h2>
  </header>
  <div class="dct-dialog-body"><p>Esta acción no se puede deshacer.</p></div>
  <form class="dct-dialog-actions" method="dialog">
    <button class="dct-button" type="submit" value="cancel">Cancelar</button>
    <button class="dct-button dct-is-danger" type="submit" value="confirm">Eliminar</button>
  </form>
</dialog>
<script>
  const deleteTrigger = document.querySelector("#delete-project");
  const deleteDialog = document.querySelector("#delete-dialog");

  deleteTrigger.addEventListener("click", () => {
    deleteDialog.returnValue = "";
    deleteDialog.showModal();
  });
  deleteDialog.addEventListener("close", () => {
    if (deleteDialog.returnValue === "confirm") {
      // Ejecuta aquí la eliminación desde la aplicación.
    }
    deleteTrigger.focus();
  });
</script>
```

## Encabezado de página con acciones

La toolbar y el page header son composiciones de aplicación; sus clases `app-*` no son API de dctcss. El texto largo comprueba que las acciones envuelven sin tapar el título.

```css
.app-page-header {
  align-items: end;
  display: flex;
  flex-wrap: wrap;
  gap: var(--dct-space-4) var(--dct-space-6);
  justify-content: space-between;
}

.app-page-header__copy {
  max-inline-size: var(--dct-content-measure);
}

.app-toolbar {
  align-items: center;
  display: flex;
  flex-wrap: wrap;
  gap: var(--dct-control-gap);
}
```

```html
<header class="app-page-header">
  <div class="app-page-header__copy dct-stack">
    <p class="dct-meta">Operaciones / trimestre actual</p>
    <h1 class="dct-title">Proyectos con entregas que necesitan revisión antes del cierre mensual</h1>
    <p class="dct-subtitle">Coordina responsables, fechas y dependencias sin perder el contexto del equipo.</p>
  </div>
  <div class="app-toolbar" aria-label="Acciones de la página">
    <button class="dct-button" type="button">Exportar</button>
    <a class="dct-button dct-is-primary" href="/proyectos/nuevo">Crear proyecto</a>
  </div>
</header>
```

## Dashboard básico con KPIs

Usa `.dct-card.dct-is-stat` con una etiqueta textual y `.dct-card-value`. El único ajuste local de este ejemplo cambia el mínimo de columna. Para tarjetas enlazables consulta el [panel de administración](#panel-de-administración).

```css
.app-kpi-grid
{
  --dct-grid-min: 13rem;
}
```

```html
<main class="dct-stack dct-gap-6 dct-container">
  <header class="dct-stack">
    <p class="dct-meta">Actualizado hoy a las 09:30</p>
    <h1 class="dct-title">Resumen operativo</h1>
  </header>
  <section class="app-kpi-grid dct-grid dct-gap-4" aria-label="Indicadores principales">
    <div class="dct-card dct-is-stat"><div class="dct-card-body"><p class="dct-meta">Proyectos activos</p><p class="dct-card-value">24</p><p class="dct-card-content">Tres requieren atención esta semana.</p></div></div>
    <div class="dct-card dct-is-stat dct-is-success"><div class="dct-card-body"><p class="dct-meta">Entregas en plazo</p><p class="dct-card-value">92 %</p><p class="dct-card-content">Dos puntos más que el mes anterior.</p></div></div>
    <div class="dct-card dct-is-stat"><div class="dct-card-body"><p class="dct-meta">Revisiones abiertas</p><p class="dct-card-value">7</p><p class="dct-card-content">La revisión más antigua lleva cuatro días.</p></div></div>
  </section>
  <section class="dct-stack" aria-labelledby="dashboard-work-title">
    <h2 class="dct-title" id="dashboard-work-title">Trabajo prioritario</h2>
    <aside class="dct-message dct-is-warning" aria-labelledby="dashboard-warning-title"><div class="dct-message-body"><p class="dct-message-title" id="dashboard-warning-title">Una entrega está bloqueada</p><p class="dct-message-content">Atlas necesita aprobación legal antes del viernes.</p></div></aside>
  </section>
</main>
```

## Empty state con acción opcional

Si aún no hay registros, ofrece crear el primero. Si hay filtros, permite limpiarlos como en el panel. Omite las acciones sin destino útil. Esta versión usa solo el framework; más abajo se muestra una alternativa con borde discontinuo.

```html
<div class="dct-card">
  <div class="dct-card-body dct-items-center dct-text-center">
    <p class="dct-card-content">Ningún pedido coincide con los filtros.</p>
    <a class="dct-button" href="/pedidos">Limpiar filtros</a>
  </div>
</div>
```

```css
.app-empty-state {
  border: 1px dashed var(--dct-color-border-strong);
  border-radius: var(--dct-radius-lg);
  display: grid;
  justify-items: center;
  padding: var(--dct-panel-padding);
  text-align: center;
}

.app-empty-state > * {
  max-inline-size: var(--dct-content-measure);
}
```

```html
<section class="app-empty-state dct-stack" aria-labelledby="empty-projects-title">
  <svg class="dct-icon dct-is-large" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
  <h2 class="dct-title" id="empty-projects-title">Todavía no hay proyectos</h2>
  <p class="dct-subtitle">Crea el primero para organizar responsables, entregas y conversaciones del equipo en un mismo lugar.</p>
  <p><a class="dct-button dct-is-primary" href="/proyectos/nuevo">Crear el primer proyecto</a></p>
</section>
```

## Lista de actividad

Esta lista conserva orden cronológico y contenido largo. La composición `app-activity` no es un componente estable.

```css
.app-activity {
  list-style: none;
  margin: 0;
  padding: 0;
}

.app-activity__item {
  border-block-end: 1px solid var(--dct-color-border-subtle);
  display: grid;
  gap: var(--dct-space-2) var(--dct-space-3);
  grid-template-columns: auto minmax(0, 1fr);
  padding-block: var(--dct-navigation-padding-block);
}

.app-activity__item:last-child {
  border-block-end: 0;
}

.app-activity__body {
  overflow-wrap: anywhere;
}
```

```html
<article class="dct-card" aria-labelledby="activity-title">
  <div class="dct-card-body">
    <h2 class="dct-card-title" id="activity-title">Actividad reciente</h2>
    <ol class="app-activity">
      <li class="app-activity__item"><span class="dct-avatar" aria-hidden="true">AL</span><div class="app-activity__body"><p><strong>Ada Lovelace</strong> aprobó la propuesta de arquitectura del proyecto Atlas.</p><p class="dct-meta"><time datetime="2026-07-27T09:10:00Z">Hoy, 09:10 UTC</time></p></div></li>
      <li class="app-activity__item"><span class="dct-avatar" aria-hidden="true">GH</span><div class="app-activity__body"><p><strong>Grace Hopper</strong> solicitó cambios en una entrega con un nombre excepcionalmente largo para comprobar el ajuste del contenido.</p><p class="dct-meta"><time datetime="2026-07-26T17:45:00Z">Ayer, 17:45 UTC</time></p></div></li>
    </ol>
  </div>
</article>
```

## Ajustes con densidad compacta

Aplica la densidad al subárbol que la necesita. No inventes modificadores compactos por componente ni reduzcas manualmente cada control.

```css
.app-settings-panel {
  background: var(--dct-color-surface);
  border: 1px solid var(--dct-color-border-subtle);
  border-radius: var(--dct-radius-lg);
  padding: var(--dct-panel-padding);
}
```

```html
<section class="app-settings-panel dct-stack" data-dct-density="compact" aria-labelledby="compact-settings-title">
  <header class="dct-stack">
    <h2 class="dct-title" id="compact-settings-title">Preferencias de notificación</h2>
    <p class="dct-subtitle">La densidad se hereda solo dentro de este panel de configuración.</p>
  </header>
  <form action="/ajustes/notificaciones" method="post">
    <fieldset class="dct-fieldset">
      <legend class="dct-legend">Canales</legend>
      <label class="dct-switch"><input name="email" type="checkbox" role="switch" checked><span>Resumen por correo</span></label>
      <label class="dct-switch"><input name="browser" type="checkbox" role="switch"><span>Avisos en el navegador</span></label>
      <div class="dct-field"><label class="dct-label" for="compact-frequency">Frecuencia</label><select class="dct-select" id="compact-frequency" name="frequency"><option value="daily">Diaria</option><option value="weekly">Semanal</option></select></div>
      <button class="dct-button dct-is-primary" type="submit">Guardar preferencias</button>
    </fieldset>
  </form>
</section>
```

## Ajustes: frecuencia junto al resumen

Pulido de «Ajustes con densidad compacta». La frecuencia estaba separada del resumen por correo y no decía a qué avisos afectaba. Agrupa el resumen y su frecuencia bajo «Correo», y separa el canal independiente bajo «Navegador». Conserva `POST /ajustes/notificaciones`, `email`, `browser`, `frequency`, las opciones y el guardado. No ocultes ni deshabilites la frecuencia sin que lo indique el comportamiento de la aplicación.

Reutiliza el CSS de `.app-settings-panel` de la receta anterior para mantener la misma superficie en ambas versiones.

Si colocas las dos versiones en columnas adaptables, comprueba que las leyendas siguen dentro de su columna al ampliar el texto y reducir la ventana. Si una leyenda conserva la anchura anterior al redimensionar en WebKit, aplica `inline-size: auto` a las leyendas de esa comparación desde el CSS de aplicación.

```html
<section class="app-settings-panel dct-stack" data-dct-density="compact" aria-labelledby="polished-settings-title">
  <h2 class="dct-title" id="polished-settings-title">Preferencias de notificación</h2>
  <form action="/ajustes/notificaciones" method="post">
    <div class="dct-stack">
      <fieldset class="dct-fieldset">
        <legend class="dct-legend">Correo</legend>
        <label class="dct-switch"><input name="email" type="checkbox" role="switch" checked><span>Resumen por correo</span></label>
        <div class="dct-field">
          <label class="dct-label" for="polished-frequency">Frecuencia del resumen por correo</label>
          <select class="dct-select" id="polished-frequency" name="frequency"><option value="daily">Diaria</option><option value="weekly">Semanal</option></select>
        </div>
      </fieldset>
      <fieldset class="dct-fieldset">
        <legend class="dct-legend">Navegador</legend>
        <label class="dct-switch"><input name="browser" type="checkbox" role="switch"><span>Avisos en el navegador</span></label>
      </fieldset>
      <div><button class="dct-button dct-is-primary" type="submit">Guardar preferencias</button></div>
    </div>
  </form>
</section>
```

## Cola o grupos para pedidos retenidos

Decide cómo se asigna el trabajo antes de elegir el layout. Si una persona resuelve todos los bloqueos, usa una **cola por hora**: la aplicación ordena por salida y la lista ordenada expresa esa prioridad. Si cada equipo resuelve una clase de bloqueo, usa **grupos por causa**: cada grupo tiene un título y conserva el orden de salida dentro de él. Si el mismo equipo atiende todos los grupos, esta segunda vista dificulta ver qué pedido vence primero.

Ambas vistas necesitan los mismos datos: pedido, hora, bloqueo y enlace a la ficha. Pon el primer pedido y su acción por delante de indicadores generales. A tamaño móvil, deja que la acción pase a una segunda línea de la misma fila si no cabe.

```html
<section class="dct-stack" aria-labelledby="queue-title">
  <h2 class="dct-title" id="queue-title">Pedidos retenidos por hora de salida</h2>
  <ol class="dct-stack">
    <li><div class="dct-cluster dct-justify-between"><p><strong>11:30 · DCT-1042</strong> — Faltan dos unidades del recambio R-18.</p><a href="/pedidos/DCT-1042">Revisar inventario del DCT-1042</a></div></li>
    <li><div class="dct-cluster dct-justify-between"><p><strong>13:00 · DCT-1043</strong> — Falta el número de portal.</p><a href="/pedidos/DCT-1043">Comprobar dirección del DCT-1043</a></div></li>
    <li><div class="dct-cluster dct-justify-between"><p><strong>16:00 · DCT-1044</strong> — La última unidad de la pieza P-7 está dañada.</p><a href="/pedidos/DCT-1044">Buscar un reemplazo para el DCT-1044</a></div></li>
  </ol>
</section>
```

```html
<section class="dct-stack" aria-labelledby="groups-title">
  <h2 class="dct-title" id="groups-title">Pedidos retenidos por causa</h2>
  <section class="dct-stack" aria-labelledby="inventory-title">
    <h3 id="inventory-title">Inventario</h3>
    <ul class="dct-stack">
      <li><div class="dct-cluster dct-justify-between"><p><strong>11:30 · DCT-1042</strong> — Faltan dos unidades del recambio R-18.</p><a href="/pedidos/DCT-1042">Revisar inventario del DCT-1042</a></div></li>
      <li><div class="dct-cluster dct-justify-between"><p><strong>16:00 · DCT-1044</strong> — La última unidad de la pieza P-7 está dañada.</p><a href="/pedidos/DCT-1044">Buscar un reemplazo para el DCT-1044</a></div></li>
    </ul>
  </section>
  <section class="dct-stack" aria-labelledby="address-title">
    <h3 id="address-title">Dirección</h3>
    <ul class="dct-stack">
      <li><div class="dct-cluster dct-justify-between"><p><strong>13:00 · DCT-1043</strong> — Falta el número de portal.</p><a href="/pedidos/DCT-1043">Comprobar dirección del DCT-1043</a></div></li>
    </ul>
  </section>
</section>
```

## Botón de icono accesible

El nombre pertenece al botón; el SVG visible es decorativo. Conserva un único SVG `.dct-icon` y no uses el atributo `title` como sustituto de `aria-label`.

```html
<button class="dct-button dct-is-icon-only" type="button" aria-label="Buscar proyectos">
  <svg class="dct-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path>
  </svg>
</button>
```

## Shell administrativo responsive

Combina navegación global inversa, menú local y contenido en un orden DOM útil para móvil. Para colapsar el menú, añade el script de [Navbar interactiva](#navbar-interactiva) después del HTML; encuentra el destino mediante `aria-controls`.

```html
<a class="dct-skip-link" href="#admin-main">Saltar al contenido</a>
<nav class="dct-navbar dct-is-inverse" aria-label="Navegación principal de Atlas">
  <a class="dct-navbar-brand" href="/">Atlas</a>
  <button class="dct-button dct-navbar-toggle" type="button" hidden aria-expanded="true" aria-controls="admin-menu">Menú</button>
  <div class="dct-navbar-menu" id="admin-menu">
    <a class="dct-navbar-item" href="/panel" aria-current="page">Panel</a>
    <a class="dct-navbar-item" href="/proyectos">Proyectos</a>
    <div class="dct-navbar-actions"><a class="dct-button dct-is-primary" href="/proyectos/nuevo">Crear proyecto</a></div>
  </div>
</nav>
<div class="dct-container dct-sidebar-layout dct-p-4">
  <aside class="dct-sidebar">
    <nav class="dct-menu" aria-label="Secciones del panel">
      <ul class="dct-menu-list">
        <li><a class="dct-menu-item" href="/panel" aria-current="page">Resumen</a></li>
        <li><a class="dct-menu-item" href="/panel/actividad">Actividad</a></li>
      </ul>
    </nav>
  </aside>
  <main class="dct-main dct-stack" id="admin-main" tabindex="-1">
    <h1 class="dct-title">Resumen operativo</h1>
    <p class="dct-subtitle">Pedidos, capacidad y riesgos del equipo.</p>
  </main>
</div>
```

## Panel de filtros responsive

Usa `.dct-filter-bar` en `form`, `fieldset` o `div`. Las columnas se ajustan con `--dct-grid-min`. Agrupa botones y enlaces en `.dct-filter-actions`. Reserva `.dct-filter-full` para un hijo directo que ocupe la fila completa.

```html
<form action="/pedidos" method="get">
  <fieldset class="dct-fieldset">
    <legend class="dct-legend">Filtrar pedidos</legend>
    <div class="dct-filter-bar">
      <div class="dct-field">
        <label class="dct-label" for="filter-status">Estado</label>
        <select class="dct-select" id="filter-status" name="status"><option value="">Todos</option><option value="open">Abiertos</option></select>
      </div>
      <div class="dct-field">
        <label class="dct-label" for="filter-query">Buscar</label>
        <input class="dct-input" id="filter-query" name="query" type="search">
      </div>
      <div class="dct-filter-actions">
        <button class="dct-button dct-is-primary" type="submit">Aplicar filtros</button>
        <a class="dct-button" href="/pedidos">Limpiar</a>
      </div>
    </div>
  </fieldset>
</form>
```

## Panel de administración

Ejemplo de inventario. Sin JavaScript se ven todas las filas, los detalles y los destinos. La galería activa filtros, seguimiento temporal y paginación con código privado de la web. En una aplicación con servidor, entrega ya filtradas las filas y genera las URL y los controles en cada respuesta.

### Barra lateral e indicadores

`.dct-sidebar.dct-is-sticky` ocupa `100dvh` a partir de `64rem`. Deja espacio interior para el foco y ajusta la altura y el desplazamiento si la aplicación tiene cabecera fija. En móvil se integra en el flujo. Para el KPI usa `strong`, `p` o `span` con `.dct-card-value` y una etiqueta que identifique el destino.

### Estados y distribución

`.dct-badge.dct-is-dotted` añade un punto decorativo. En una distribución, calcula los porcentajes en la aplicación, comprueba el total y omite la barra si es cero. Cada `span.dct-progress-segment` recibe su ancho de los datos; aquí se usan porcentajes fijos de ejemplo. Admite los cuatro tonos de Card. Mantén `aria-hidden="true"` en el gráfico y publica la leyenda fuera. Para una tarea en curso usa `progress.dct-progress`.

### Tabla con acciones y detalle

Usa `.dct-is-actions` en `th` y `td`. Conserva el detalle dentro de la celda para que `summary` controle su contenido nativo. El botón conmutable conserva su nombre y la aplicación actualiza `aria-pressed` entre `true` y `false`.

### Intervalo y salto de página

Coloca `.dct-pagination-summary` antes de la lista. Reserva `.dct-pagination-label` para texto acompañado de una flecha visible: por debajo de `40rem` sigue disponible para lectores de pantalla. El formulario `.dct-pagination-jump` lleva input numérico etiquetado y botón de envío como hijos directos. Al paginar conserva los filtros en los enlaces y como campos ocultos del GET. Sustituye el enlace de un paso no disponible por `span` con `aria-disabled="true"`.

```html
<div class="dct-sidebar-layout" id="stock-panel" data-dct-density="compact">
  <aside class="dct-sidebar dct-is-sticky dct-p-2">
    <nav class="dct-stack" aria-label="Inventario">
      <a href="#stock-summary">Existencias</a>
      <a href="#stock-results">Artículos</a>
    </nav>
  </aside>
  <div class="dct-main dct-stack">
    <div class="dct-grid" id="stock-summary">
      <a class="dct-card dct-is-stat dct-is-warning" href="#stock-orders">
        <div class="dct-card-body">
          <strong>Por reponer ↗</strong>
          <span class="dct-card-value">2</span>
          <p class="dct-card-content">Consultar lista de compra</p>
        </div>
      </a>
      <div class="dct-card dct-is-stat dct-is-success">
        <div class="dct-card-body">
          <strong>Con existencias</strong>
          <span class="dct-card-value">3</span>
          <p class="dct-card-content">Listos para el envío</p>
        </div>
      </div>
    </div>
    <div class="dct-progress-stacked" aria-hidden="true">
      <span class="dct-progress-segment dct-is-warning" style="width: 40%"></span>
      <span class="dct-progress-segment dct-is-success" style="width: 60%"></span>
    </div>
    <p id="stock-orders">Por reponer: 2 de 5 (cajas y cinta). Con existencias: 3 de 5.</p>
    <div hidden id="stock-tools">
      <form class="dct-filter-bar" method="get" aria-label="Filtrar artículos">
        <div class="dct-field">
          <label class="dct-label" for="stock-query">Artículo</label>
          <input class="dct-input" type="search" id="stock-query" name="q">
        </div>
        <div class="dct-filter-actions">
          <button type="submit" class="dct-button dct-is-primary">Filtrar</button>
          <button type="reset" class="dct-button">Limpiar</button>
        </div>
        <fieldset class="dct-fieldset dct-filter-full">
          <legend class="dct-legend">Disponibilidad</legend>
          <div class="dct-cluster">
            <label class="dct-choice dct-is-chip"><input type="radio" name="estado" value="todos" checked>Todos</label>
            <label class="dct-choice dct-is-chip"><input type="radio" name="estado" value="agotado">Por reponer</label>
            <label class="dct-choice dct-is-chip"><input type="radio" name="estado" value="disponible">Con existencias</label>
          </div>
        </fieldset>
      </form>
    </div>
    <div class="dct-stack" id="stock-results" tabindex="-1">
      <div class="dct-table-wrap" tabindex="0" role="region" aria-label="Artículos del almacén" id="stock-table">
        <table class="dct-table dct-is-compact">
          <caption class="dct-table-caption">Almacén central</caption>
          <thead><tr><th scope="col">Artículo y ubicación</th><th scope="col">Estado y prioridad</th></tr></thead>
          <tbody>
            <tr>
              <th scope="row"><details><summary>Cajas</summary>Pasillo 1</details></th>
              <td><span class="dct-badge dct-is-dotted dct-is-warning">Agotado</span> <span class="dct-block dct-meta">Urgente</span></td>
            </tr>
            <tr>
              <th scope="row"><details><summary>Sobres</summary>Pasillo 2</details></th>
              <td><span class="dct-badge dct-is-dotted dct-is-success">Disponible</span> <span class="dct-block dct-meta">Normal</span></td>
            </tr>
            <tr>
              <th scope="row"><details><summary>Cinta</summary>Pasillo 3</details></th>
              <td><span class="dct-badge dct-is-dotted dct-is-warning">Agotado</span> <span class="dct-block dct-meta">Urgente</span></td>
            </tr>
            <tr>
              <th scope="row"><details><summary>Etiquetas</summary>Pasillo 4</details></th>
              <td><span class="dct-badge dct-is-dotted dct-is-success">Disponible</span> <span class="dct-block dct-meta">Normal</span></td>
            </tr>
            <tr>
              <th scope="row"><details><summary>Papel</summary>Pasillo 5</details></th>
              <td><span class="dct-badge dct-is-dotted dct-is-success">Disponible</span> <span class="dct-block dct-meta">Normal</span></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div hidden id="stock-pages">
        <nav class="dct-pagination" aria-label="Páginas del almacén">
          <span class="dct-pagination-summary" role="status">1–2 de 5</span>
          <ul class="dct-pagination-list">
            <li><span class="dct-pagination-link" role="link" aria-disabled="true">← <span class="dct-pagination-label">Anterior</span></span></li>
            <li>
              <form class="dct-pagination-jump" method="get">
                <label for="stock-page">Página</label>
                <input id="stock-page" class="dct-input" type="number" name="p" min="1" max="3" value="1" required>
                <button type="submit" class="dct-button">Ir</button>
              </form>
            </li>
            <li><a class="dct-pagination-link" href="#stock-table"><span class="dct-pagination-label">Siguiente</span> →</a></li>
          </ul>
        </nav>
      </div>
    </div>
  </div>
</div>
```

La galería añade una columna de seguimiento independiente de la prioridad. Usa `th.dct-is-actions` y `td.dct-is-actions` para el encabezado y las celdas. El botón conserva el estado mientras permanezca en el documento. `aria-pressed="true"` activa el estilo pulsado incluso con colores forzados. El validador acepta también `false`, `mixed` (selección parcial) y `undefined` (sin estado conmutable); para un botón binario usa solo `true` y `false`.

```html
<button type="button" class="dct-button dct-is-small" aria-pressed="false" aria-label="Seguir Cajas" id="follow-boxes">Seguir</button>
<script>
  const follow = document.getElementById("follow-boxes");
  follow.addEventListener("click", () =>
  {
    follow.setAttribute("aria-pressed", String(follow.getAttribute("aria-pressed") !== "true"));
  });
</script>
```

## Selección múltiple con buscador

El buscador y las acciones masivas son mejoras locales. El formulario envía también las opciones marcadas que la búsqueda oculta. La altura máxima pertenece a la aplicación. Oculta el envoltorio de cada opción para conservar el comportamiento nativo de `hidden`.

```html
<form method="get" action="/articulos">
  <details id="zones">
    <summary>Filtrar por zona</summary>
    <div hidden>
      <label for="zone-query">Buscar zona</label>
      <input class="dct-input" id="zone-query" type="search">
      <button class="dct-button" type="button" value="all">Marcar visibles</button>
      <button class="dct-button" type="button" value="none">Desmarcar visibles</button>
    </div>
    <fieldset class="dct-fieldset">
      <legend class="dct-legend">Zonas de reparto</legend>
      <div class="dct-grid dct-overflow-y-auto dct-p-2" role="region" aria-label="Opciones de zona" tabindex="0" style="max-block-size: 16rem">
        <div><label class="dct-choice dct-is-chip"><input type="checkbox" name="zona[]" value="norte">Norte</label></div>
        <div><label class="dct-choice dct-is-chip"><input type="checkbox" name="zona[]" value="sur">Sur</label></div>
      </div>
    </fieldset>
  </details>
  <button class="dct-button" type="submit">Aplicar zonas</button>
</form>
<script>
  const zones = document.getElementById("zones");
  const search = zones.querySelector("input[type=search]");
  const choices = zones.querySelectorAll("input[type=checkbox]");
  search.parentElement.hidden = false;
  search.addEventListener("input", () =>
  {
    for (const choice of choices)
    {
      choice.closest("div").hidden = !choice.labels[0].textContent.toLowerCase().includes(search.value.trim().toLowerCase());
    }
  });
  for (const button of zones.querySelectorAll("button"))
  {
    button.addEventListener("click", () =>
    {
      for (const choice of choices)
      {
        if (!choice.closest("div").hidden && !choice.disabled) choice.checked = button.value === "all";
      }
    });
  }
</script>
```

## Formulario móvil con acciones sticky

La barra sticky pertenece a la aplicación. Mantiene fondo, borde y separación para no ocultar contenido; los botones siguen el orden DOM y vuelven a ancho automático desde `40rem`.

```css
.app-mobile-form {
  padding-block-end: calc(var(--dct-control-height) + var(--dct-space-6));
}

.app-sticky-actions {
  background: var(--dct-color-surface);
  border-block-start: 1px solid var(--dct-color-border-subtle);
  bottom: 0;
  display: flex;
  flex-wrap: wrap;
  gap: var(--dct-space-2);
  padding: var(--dct-space-3) var(--dct-container-gutter);
  position: sticky;
  z-index: 10;
}
```

```html
<form class="app-mobile-form dct-stack" action="/perfil" method="post">
  <fieldset class="dct-fieldset">
    <legend class="dct-legend">Datos del perfil</legend>
    <div class="dct-field">
      <label class="dct-label" for="profile-name">Nombre</label>
      <input class="dct-input" id="profile-name" name="name" type="text" autocomplete="name" required>
    </div>
    <div class="dct-field">
      <label class="dct-label" for="profile-email">Correo electrónico</label>
      <input class="dct-input" id="profile-email" name="email" type="email" autocomplete="email" required>
    </div>
  </fieldset>
  <div class="app-sticky-actions">
    <button class="dct-button dct-is-primary dct-is-fullwidth-mobile" type="submit">Guardar cambios</button>
    <a class="dct-button dct-is-fullwidth-mobile" href="/perfil">Cancelar</a>
  </div>
</form>
```

No uses sticky si tapa errores, ayuda o controles al ampliar el texto. La aplicación debe probar teclado virtual, zoom, safe areas de su plataforma, validación y retorno del foco; si no puede garantizarlo, usa acciones normales al final del formulario.

## Resumen por contenedor

El mismo resumen de entrega cabe en una columna lateral o en el área principal. El padre declara el contenedor y su hijo cambia de distribución al disponer de 28rem. Sin consultas de contenedor se conserva una columna. `app-panel-lateral` solo representa el espacio más reducido en este ejemplo.

```css
.app-panel-entrega
{
  container-type: inline-size;
}

.app-panel-lateral
{
  max-inline-size: 20rem;
}

.app-resumen-entrega
{
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  gap: var(--dct-space-3);
}

@container (min-width: 28rem)
{
  .app-resumen-entrega
  {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

}
```

```html
<div class="dct-stack">
  <div class="dct-card app-panel-entrega app-panel-lateral">
    <div class="dct-card-body">
      <dl class="dct-detail-list app-resumen-entrega">
        <div class="dct-detail-pair"><dt>Pedido</dt><dd>Atlas</dd></div>
        <div class="dct-detail-pair"><dt>Destino</dt><dd>Almacén de suministros del norte</dd></div>
      </dl>
    </div>
  </div>
  <div class="dct-card app-panel-entrega">
    <div class="dct-card-body">
      <dl class="dct-detail-list app-resumen-entrega">
        <div class="dct-detail-pair"><dt>Pedido</dt><dd>Boreal</dd></div>
        <div class="dct-detail-pair"><dt>Destino</dt><dd>Centro de distribución regional</dd></div>
      </dl>
    </div>
  </div>
</div>
```

## Acordeones exclusivos por grupo

Comparte un `name` no vacío entre los `details` del mismo grupo. Usa otro nombre para cada grupo independiente, incluso si está en otro contenedor: la envoltura visual no delimita la exclusividad. Como máximo un panel por grupo debe llevar `open` inicialmente. Si el navegador ignora `name`, todos siguen pudiendo abrirse y cerrarse por separado.

```html
<h3>Envío</h3>
<div class="dct-accordion">
  <details class="dct-disclosure" name="pedido-envio" open>
    <summary class="dct-disclosure-summary">Preparación</summary>
    <p class="dct-disclosure-content">El almacén prepara el pedido.</p>
  </details>
  <details class="dct-disclosure" name="pedido-envio">
    <summary class="dct-disclosure-summary">Seguimiento</summary>
    <p class="dct-disclosure-content">Recibirás el localizador por correo.</p>
  </details>
</div>
<h3>Devolución</h3>
<div class="dct-accordion">
  <details class="dct-disclosure" name="pedido-devolucion" open>
    <summary class="dct-disclosure-summary">Plazo</summary>
    <p class="dct-disclosure-content">Dispones de treinta días desde la entrega.</p>
  </details>
  <details class="dct-disclosure" name="pedido-devolucion">
    <summary class="dct-disclosure-summary">Recogida</summary>
    <p class="dct-disclosure-content">Elige un horario para la recogida.</p>
  </details>
</div>
```
## Cola de pedidos: cuatro estados

Cuando la cola es la tarea principal de la pantalla, ponla justo debajo de
`.dct-display`. Usa una sola superficie para el conjunto: después de la cola,
apila la ficha en `.dct-stack` y distribuye filtros y acciones del informe con
`.dct-grid`. Si hace falta marcar dónde empieza una sección, usa un borde
superior con `--dct-color-border-subtle` en el CSS de la aplicación. Deja los
avisos dentro de la sección a la que afectan.

Renderiza solo el estado actual de cada región. Estas cuatro muestras están
juntas para poder compararlas. Conserva el encabezado y el espacio de la cola
durante la carga; no presentes las líneas de espera como pedidos. Si hay una
actualización dinámica, mantén un `role="status"` presente antes de cambiar su
texto, y aplica `aria-busy` solo a la región que se carga. Ante un fallo, no
confundas una consulta fallida con una cola vacía.

```html
<details class="dct-disclosure">
  <summary class="dct-disclosure-summary">Cargando pedidos</summary>
  <div class="dct-disclosure-content dct-stack">
    <p role="status">Consultando los pedidos retenidos…</p>
    <div class="app-queue-placeholder" aria-hidden="true"><span></span><span></span><span></span></div>
  </div>
</details>
<details class="dct-disclosure">
  <summary class="dct-disclosure-summary">Sin pedidos retenidos</summary>
  <div class="dct-disclosure-content">
    <p>No hay pedidos retenidos para la salida de hoy.</p>
  </div>
</details>
<details class="dct-disclosure">
  <summary class="dct-disclosure-summary">Sin coincidencias</summary>
  <div class="dct-disclosure-content dct-stack">
    <p>Hay pedidos retenidos, pero ninguno coincide con el filtro de inventario.</p>
    <a class="dct-button" href="#cola-datos">Ver la cola sin filtros</a>
  </div>
</details>
<details class="dct-disclosure">
  <summary class="dct-disclosure-summary">Error de consulta</summary>
  <div class="dct-disclosure-content">
    <div class="dct-message dct-is-danger" role="status">
      <div class="dct-message-body">
        <p class="dct-message-content">No se pudo consultar la cola.</p>
      </div>
    </div>
    <a class="dct-button dct-mb-2" href="#cola-datos">Ver el estado con datos de ejemplo</a>
  </div>
</details>
<details class="dct-disclosure" open>
  <summary class="dct-disclosure-summary">Pedidos disponibles</summary>
  <div class="dct-disclosure-content dct-stack" id="cola-datos" tabindex="-1">
    <ol class="dct-stack">
      <li><a href="#cola-pedido-142">Pedido 142</a>: falta inventario. Sale a las <time datetime="11:00">11:00</time>.</li>
      <li><a href="#cola-pedido-145">Pedido 145</a>: falta confirmar el domicilio. Sale a las <time datetime="12:30">12:30</time>.</li>
    </ol>
    <dl class="dct-detail-list dct-stack">
      <div class="dct-detail-pair"><dt id="cola-pedido-142" tabindex="-1">Pedido 142</dt><dd>Revisar el stock del lote antes de preparar el envío.</dd></div>
      <div class="dct-detail-pair"><dt id="cola-pedido-145" tabindex="-1">Pedido 145</dt><dd>Confirmar la calle y el número con el cliente.</dd></div>
    </dl>
  </div>
</details>
```

```css
.app-queue-placeholder
{
  display: grid;
  gap: var(--dct-space-2);
}

.app-queue-placeholder > span
{
  background: var(--dct-color-surface-subtle);
  border: 1px solid var(--dct-color-border-subtle);
  border-radius: var(--dct-radius-sm);
  min-block-size: var(--dct-control-height);
}
```

En una aplicación, el enlace de quitar filtros lleva a la URL de la cola sin
filtros. En el error de consulta, ofrece un botón «Reintentar» que vuelva a
consultar sin borrar los filtros; vuelve a cargar y anuncia después el resultado.
Si reemplazas el botón después de activarlo, lleva el foco a un punto estable de
la cola. La muestra enlaza al estado de ejemplo, no realiza la consulta.

## Formulario que conserva los valores al fallar

La muestra representa la respuesta HTML del servidor a un POST rechazado.
El servidor vuelve a renderizar los valores sanitizados para su contexto HTML,
mantiene la ayuda y añade los errores; tras un POST correcto puede redirigir
a un GET de confirmación. Usa la protección de formularios del proyecto y
el [CSS del formulario completo](#formulario-completo).

```html
<form class="app-recovery-form" action="/contacto" method="post">
  <fieldset class="dct-fieldset dct-gap-5 app-contact-fields">
    <legend class="dct-legend">Solicitud de contacto</legend>
    <div class="dct-message dct-is-danger" role="group" aria-labelledby="contact-error-title" tabindex="-1">
      <div class="dct-message-body">
        <h3 id="contact-error-title" class="dct-message-title">No se pudo enviar la solicitud</h3>
        <ul><li><a href="#recovery-email">Ya hay una solicitud abierta con este correo</a></li></ul>
      </div>
    </div>
    <div class="dct-field-group">
      <div class="dct-field">
        <label class="dct-label" for="recovery-name">Nombre</label>
        <input class="dct-input" id="recovery-name" name="name" type="text" value="Noa Vidal" autocomplete="name" required>
      </div>
      <div class="dct-field dct-is-error">
        <label class="dct-label" for="recovery-email">Correo electrónico</label>
        <input class="dct-input" id="recovery-email" name="email" type="email" value="noa@example.com"
          autocomplete="email" required aria-invalid="true" aria-describedby="recovery-email-help recovery-email-error">
        <p class="dct-help dct-text-muted" id="recovery-email-help">Usaremos este correo para responderte.</p>
        <p class="dct-help" id="recovery-email-error">Ya hay una solicitud abierta con este correo. Introduce otro o espera la respuesta.</p>
      </div>
    </div>
    <div class="dct-field">
      <label class="dct-label" for="recovery-topic">Motivo</label>
      <select class="dct-select" id="recovery-topic" name="topic" required>
        <option value="">Selecciona un motivo</option>
        <option value="support" selected>Soporte</option>
        <option value="sales">Ventas</option>
      </select>
    </div>
    <div class="dct-field">
      <label class="dct-label" for="recovery-message">Mensaje</label>
      <textarea class="dct-textarea" id="recovery-message" name="message" rows="5" required aria-describedby="recovery-message-help">Necesito cambiar el correo de facturación.</textarea>
      <p class="dct-help" id="recovery-message-help">No incluyas información sensible.</p>
    </div>
    <label class="dct-choice">
      <input name="terms" type="checkbox" required checked>
      <span>Acepto las condiciones de contacto.</span>
    </label>
    <div class="dct-cluster app-contact-actions">
      <button class="dct-button dct-is-primary" type="submit">Enviar solicitud</button>
    </div>
  </fieldset>
</form>
```

En la respuesta de error, enfoca el resumen una vez tras el envío (también si
se sustituye el HTML sin navegar). Sus enlaces llevan a los campos. Si mejoras
la validación con JS, revisa el campo después de que se haya usado; al corregir
el valor elimina el mensaje obsoleto, `aria-invalid`, la clase de error y solo
el ID de error de `aria-describedby`. Conserva la ayuda y el valor. Que
desaparezca un error obsoleto no confirma que el nuevo valor esté disponible.
Omite «Limpiar» en esa respuesta: la tarea es corregir los datos conservados.

```js
const form = document.querySelector(".app-recovery-form");
const summary = form.querySelector('[aria-labelledby="contact-error-title"]');
const email = form.querySelector("#recovery-email");
const rejectedEmail = email.value;

function clearStaleError()
{
  if (email.value === rejectedEmail || !email.validity.valid) return;
  email.closest(".dct-field").classList.remove("dct-is-error");
  email.removeAttribute("aria-invalid");
  email.setAttribute("aria-describedby", "recovery-email-help");
  form.querySelector("#recovery-email-error").remove();
  summary.remove();
  email.removeEventListener("input", clearStaleError);
}

summary.focus();
email.addEventListener("input", clearStaleError);
```

Este código se carga solo en esa respuesta y sustituye un único error, el del
ejemplo. Si hay varios, quita solo su entrada del resumen y conserva las demás.
Deja la validación del servidor aunque no haya JavaScript.

## Tabla móvil con identidad de fila

Mantén la tabla nativa. El identificador enlazado permite abrir la ficha desde
cualquier posición horizontal cuando el ancho del contenedor deja espacio para
la columna fija **y** los datos. En el espacio más estrecho, incluidos los casos
que se estrechan al ampliar texto, usa el desplazamiento normal. El límite de
la columna fija vale para identificadores cortos; no congeles nombres largos.

```css
.app-order-table
{
  container-type: inline-size;
}

@container (min-width: 22rem)
{
  .app-order-table :is(thead th:first-child, tbody th[scope="row"])
  {
    background: var(--dct-color-surface);
    border-inline-end: 1px solid var(--dct-color-border);
    inset-inline-start: 0;
    position: sticky;
    z-index: 1;
  }
}
```

```html
<div class="app-order-table dct-stack">
  <div class="dct-table-wrap" tabindex="0" role="region" aria-labelledby="mobile-orders-caption">
    <table class="dct-table">
      <caption class="dct-table-caption" id="mobile-orders-caption">Pedidos con seguimiento</caption>
      <thead><tr><th scope="col">Pedido</th><th scope="col">Destino</th><th scope="col">Salida</th><th scope="col">Estado</th><th scope="col" class="dct-is-numeric">Importe</th></tr></thead>
      <tbody>
        <tr><th scope="row"><a href="#mobile-order-142">142</a></th><td>Almacén norte</td><td>11:00</td><td>Pendiente de stock</td><td class="dct-is-numeric">125,20 EUR</td></tr>
        <tr><th scope="row"><a href="#mobile-order-145">145</a></th><td>Almacén central</td><td>12:30</td><td>Dirección sin confirmar</td><td class="dct-is-numeric">642,00 EUR</td></tr>
      </tbody>
    </table>
  </div>
  <dl class="dct-detail-list">
    <div class="dct-detail-pair"><dt id="mobile-order-142" tabindex="-1">Pedido 142</dt><dd>Revisar el stock del lote.</dd></div>
    <div class="dct-detail-pair"><dt id="mobile-order-145" tabindex="-1">Pedido 145</dt><dd>Confirmar el domicilio.</dd></div>
  </dl>
</div>
```

## Referencia de tokens, temas y densidad

Sobrescribe tokens desde CSS de aplicación:

```css
:root {
  --dct-color-accent: #8f3dff;
  --dct-color-focus: #7022d1;
  --dct-radius-md: 0.25rem;
}
```

Sin atributo se usa claro y se respeta `prefers-color-scheme: dark`. Fija un contexto con `data-dct-theme="light"` o `data-dct-theme="dark"`; la aplicación cambia y persiste el atributo si ofrece selector de tema.

Consulta la sección `tokens` del manifiesto para obtener los nombres exactos.

Personaliza grupos coherentes, no un estado aislado. Si cambias el acento, revisa también hover, soft, contrast y focus; si cambias superficies, revisa fondo, surface, subtle, raised, hover y los tres bordes; si cambias densidad, conserva alturas y paddings coherentes entre controles, paneles y navegación.

La elevación comunica profundidad: `--dct-shadow-sm` corresponde a popover, `--dct-shadow-md` a `.dct-card.dct-is-elevated` y `.dct-table-wrap.dct-is-elevated`, y `--dct-shadow-lg` a dialog. Las superficies normales permanecen planas.

### Densidad

El modo cómodo no necesita atributo. Aplica `data-dct-density="compact"` en `html` o, preferentemente, en un subárbol con muchos controles. La herencia ajusta controles, paneles y navegación; también armoniza `--dct-card-padding` y `--dct-table-cell-padding`. No crees variantes compactas por componente. `.dct-table.dct-is-compact` sigue siendo un modificador estable independiente.

```html
<section class="dct-stack" data-dct-density="compact" aria-labelledby="settings-title">
  <h2 class="dct-title" id="settings-title">Ajustes avanzados</h2>
  <div class="dct-field">
    <label class="dct-label" for="region">Región</label>
    <select class="dct-select" id="region" name="region"><option>Europa</option></select>
  </div>
</section>
```

No crees temas copiando reglas de componentes. Conserva contraste de texto, superficies, estados y foco en ambos temas.

## Referencia de layout

### Container, stack, cluster y grid

- `.dct-container`: centra y limita una región; ajusta `--dct-container-max` y `--dct-container-gutter`.
- `.dct-stack`: flujo vertical; ajusta `--dct-stack-gap`.
- `.dct-cluster`: fila Flex que envuelve; ajusta gap, alineación y justificación con sus tres tokens.
- `.dct-grid`: columnas autoajustables; ajusta `--dct-grid-min` y `--dct-grid-gap`, sin forzar un número fijo.

```html
<main class="dct-container">
  <section class="dct-stack" aria-labelledby="projects-title">
    <div class="dct-cluster">
      <h1 id="projects-title">Proyectos</h1>
      <a class="dct-button dct-is-primary" href="/proyectos/nuevo">Crear proyecto</a>
    </div>
    <div class="dct-grid">
      <article class="dct-card"><div class="dct-card-body"><h2 class="dct-card-title">Atlas</h2></div></article>
    </div>
  </section>
</main>
```

### Sidebar

`.dct-sidebar-layout` requiere descendientes `.dct-sidebar` y `.dct-main`. Es una columna en móvil y dos desde `64rem`; no colapsa ni crea landmarks.

```html
<div class="dct-sidebar-layout">
  <aside class="dct-sidebar">
    <nav class="dct-menu" aria-label="Ajustes">
      <ul class="dct-menu-list"><li><a class="dct-menu-item" href="/ajustes" aria-current="page">Perfil</a></li></ul>
    </nav>
  </aside>
  <main class="dct-main"><h1>Perfil</h1></main>
</div>
```

Elige `aside`, `main`, `section` o `div` por semántica y conserva un orden DOM útil en móvil.

Cuando un resumen deba responder al ancho de un panel en lugar del viewport, consulta [Resumen por contenedor](#resumen-por-contenedor). El CSS `app-*` pertenece a la aplicación.

## Referencia de componentes

### Content

Usa `.dct-content` en `article`, `section` o `div` para dar ritmo a HTML editorial semántico.

```html
<article class="dct-content">
  <h1>Guía de despliegue</h1>
  <p>Ejecuta las comprobaciones antes de publicar.</p>
  <blockquote>Conserva una ruta de vuelta.</blockquote>
</article>
```

No la uses como layout ni sobre controles. La aplicación debe sanear HTML generado por usuarios y mantener una jerarquía de encabezados correcta.

### Tipografía semántica

`.dct-display` destaca el encabezado único de una pantalla o pieza editorial; `.dct-title` nombra una página o sección; `.dct-subtitle` introduce el título asociado; `.dct-meta` presenta fecha, etiqueta contextual o metadato breve. Definen tipografía y color, no márgenes externos: compón el ritmo con `.dct-stack` o CSS de aplicación. Elige el elemento `h1`-`h6`, `p` o `time` por semántica, no por tamaño visual.

```html
<header class="dct-stack">
  <p class="dct-meta">Informe mensual / julio de 2026</p>
  <h1 class="dct-display">Operaciones</h1>
  <p class="dct-subtitle">Estado de entregas, capacidad y riesgos del equipo.</p>
</header>
```

### Button

Usa `button.dct-button` para acciones y `a.dct-button` para navegación. Variantes: `.dct-is-primary`, `.dct-is-secondary`, `.dct-is-danger`. Tamaños: `.dct-is-small`, `.dct-is-medium`, `.dct-is-large`. `.dct-is-fullwidth` ocupa todo el ancho siempre; `.dct-is-fullwidth-mobile` ocupa todo el ancho por debajo de `40rem` y vuelve al ancho automático desde ese punto. `.dct-is-icon-only` crea un botón cuadrado y conserva los tamaños. Combina como máximo una variante visual, un tamaño y un modificador de ancho o icono.

`.dct-is-hover-elevated` añade opcionalmente una sombra `--dct-shadow-sm` y una subida visual de 1 px solo durante hover en dispositivos que lo admiten. Úsalo únicamente con `.dct-button`, tanto en acciones como en enlaces, y combínalo con las variantes, tamaños y estados normales. No cambia dimensiones ni el layout; disabled, `aria-disabled="true"` y loading no reciben el efecto. El foco sigue usando el outline existente y active conserva el efecto de pulsación. No dependas del hover para comunicar información ni acciones; sin hover el botón conserva su apariencia normal. Con `prefers-reduced-motion: reduce` se omite la subida y se conserva la sombra con la transición reducida.

```html
<button class="dct-button dct-is-primary dct-is-hover-elevated" type="button">Guardar</button>
<a class="dct-button dct-is-secondary dct-is-hover-elevated" href="/documentacion">Documentación</a>
```

```html
<button class="dct-button dct-is-fullwidth-mobile" type="button">Continuar</button>
<button class="dct-button dct-is-primary dct-is-loading" type="button" aria-busy="true" disabled>Guardando</button>
```

Loading en un botón requiere `aria-busy="true"`, texto accesible y `disabled` para impedir su activación.

Si el informe no se puede abrir, muestra su estado como texto. Cuando el destino
esté disponible, renderiza el enlace real en su lugar.

```html
<p>Informe temporalmente no disponible</p>
```

```html
<a class="dct-button" href="/informe">Abrir informe</a>
```

Un icon button requiere `aria-label` o `aria-labelledby` en el botón y un único SVG visible `.dct-icon` con `aria-hidden="true"`. El nombre describe la acción, no la forma del dibujo. Disabled y loading conservan sus requisitos normales.

### Icon

Aplica `.dct-icon` solo a SVG inline. Admite `.dct-is-small`, `.dct-is-medium` y `.dct-is-large`. Declara `fill="currentColor"` en SVG basados en relleno o `fill="none" stroke="currentColor"` en SVG basados en trazos. dctcss no impone globalmente `fill` ni `stroke`, porque rompería la otra familia. Un ícono decorativo usa `aria-hidden="true"`; uno autónomo usa `role="img"` con `aria-label` o `aria-labelledby`.

```html
<svg class="dct-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
  <path d="m5 12 4 4L19 6"></path>
</svg>
<svg class="dct-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
  <path d="M12 2 2 12l10 10 10-10L12 2Z"></path>
</svg>
```

No uses fuentes de íconos, librerías, sprites remotos ni servicios externos. `dct-spin` es la animación pública usada internamente por botones loading.

Todos los SVG copiables siguientes comparten `viewBox`, trazo, extremos y uniones. Úsalos como iconos decorativos dentro de controles con nombre; para un SVG informativo autónomo sustituye `aria-hidden` por `role="img"` y `aria-label` o `aria-labelledby`.

```html
<!-- Añadir --><svg class="dct-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
<!-- Editar --><svg class="dct-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 20 4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"></path><path d="m14 7 3 3"></path></svg>
<!-- Eliminar --><svg class="dct-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3m3 0-1 13H7L6 7m4 4v5m4-5v5"></path></svg>
<!-- Buscar --><svg class="dct-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="m20 20-4-4"></path></svg>
<!-- Cerrar --><svg class="dct-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"></path></svg>
<!-- Menú --><svg class="dct-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
```

### Message

`.dct-message` requiere `.dct-message-body`. Ícono, título, contenido y acciones son opcionales; `.dct-message-title`, `.dct-message-content` y `.dct-message-actions` van dentro del body. Variantes: `.dct-is-info`, `.dct-is-success`, `.dct-is-warning`, `.dct-is-danger`.

```html
<aside class="dct-message dct-is-info" aria-labelledby="plan-title">
  <span class="dct-message-icon" aria-hidden="true"><svg class="dct-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"></circle></svg></span>
  <div class="dct-message-body">
    <h2 class="dct-message-title" id="plan-title">Límite del plan</h2>
    <p class="dct-message-content">Puedes mantener cinco proyectos activos.</p>
    <div class="dct-message-actions"><a class="dct-button dct-is-small" href="/planes">Ver planes</a></div>
  </div>
</aside>
```

Un mensaje estático usa `section` o `aside` nombrado. Una actualización dinámica no urgente usa `role="status"`; solo un error dinámico urgente usa `role="alert"`. La aplicación inserta y retira mensajes; no existe API dismissible.

### Card

`.dct-card` admite `article`, `div` o `a` con `href` y requiere `.dct-card-body`. `.dct-card-media` es hermana opcional del body. Dentro del body usa `.dct-card-title`, `.dct-card-subtitle`, `.dct-card-content` y `.dct-card-actions`; actions requiere también `.dct-cluster`. Una tarjeta enlazable no puede incluir otros controles ni enlaces. Admite `.dct-is-elevated`, `.dct-is-stat` y un tono `.dct-is-info`, `.dct-is-success`, `.dct-is-warning` o `.dct-is-danger`.

```html
<article class="dct-card dct-is-elevated">
  <div class="dct-card-body">
    <p class="dct-card-subtitle">Proyecto activo</p>
    <h2 class="dct-card-title">Atlas</h2>
    <p class="dct-card-content">Seguimiento de operaciones.</p>
    <div class="dct-cluster dct-card-actions"><a class="dct-button dct-is-primary" href="/proyectos/atlas">Abrir</a></div>
  </div>
</article>
```

No envuelvas toda la tarjeta en un enlace, no simules interactividad en `article` y proporciona `alt` apropiado a imágenes informativas.

### Lista de pares de detalle

Usa `dl.dct-detail-list` para los datos de una ficha. Cada hijo directo es un
`div.dct-detail-pair` con un `dt` seguido de su `dd`; estos dos elementos no
necesitan clases. La etiqueta queda encima del valor; la fila se adapta al ancho
disponible moviendo pares completos. Los textos largos se pueden partir.
`data-dct-density="compact"` en la lista o un ancestro reduce la separación.
Copia el HTML de [Lista compacta de pares](#lista-compacta-de-pares).

### Table

`.dct-table-wrap` requiere `tabindex="0"`, `role="region"` y `aria-label` o `aria-labelledby`. `table.dct-table` requiere `caption.dct-table-caption` y encabezados con `scope`.

```html
<div class="dct-table-wrap dct-is-elevated" tabindex="0" role="region" aria-labelledby="orders-caption">
  <table class="dct-table dct-is-striped dct-is-hoverable">
    <caption class="dct-table-caption" id="orders-caption">Pedidos recientes</caption>
    <thead><tr><th scope="col">Pedido</th><th class="dct-is-numeric" scope="col">Importe</th></tr></thead>
    <tbody><tr class="dct-is-success"><th scope="row">DCT-1042</th><td class="dct-is-numeric">128 EUR, completado</td></tr></tbody>
  </table>
</div>
```

Wrapper: `.dct-is-elevated`, solo cuando la profundidad comunica jerarquía. Tabla: `.dct-is-striped`, `.dct-is-hoverable`, `.dct-is-compact`. Celdas `th`/`td`: `.dct-is-numeric`. Filas `tbody tr`: `.dct-is-selected`, `.dct-is-success`, `.dct-is-warning`, `.dct-is-danger`; repite el estado como texto. La aplicación ordena, pagina y selecciona; para ordenar usa botones y mantiene `aria-sort`.

Los encabezados y `.dct-is-numeric` usan `overflow-wrap: normal`: no heredan cortes arbitrarios de palabras. `.dct-is-numeric` alinea cifras tabulares pero permite saltos entre palabras en números con texto; para importes indivisibles aplica CSS de aplicación `white-space: nowrap` solo al valor o celda correspondiente. No apliques nowrap a toda la tabla. Conserva el mínimo `--dct-table-min` de 40rem o valida el mínimo alternativo con datos largos y texto al 200%; permite la contracción de ancestros Grid/Flex. Consulta la receta de tabla responsive.

Si se pierde el contexto al desplazar la tabla, prueba la
[tabla móvil con identidad de fila](#tabla-móvil-con-identidad-de-fila).
Conserva el encabezado de fila y su enlace a la ficha cuando haya anchura para
fijarlos; con texto ampliado o en un panel estrecho, deja el scroll normal.
Comprueba también los importes localizados y la dirección RTL cuando proceda.

### Badge, progress y avatar

`span.dct-badge` es una etiqueta breve no interactiva. Admite `.dct-is-info`, `.dct-is-success`, `.dct-is-warning` y `.dct-is-danger`; el texto expresa el estado sin depender del color.

Usa una sola línea (`white-space: nowrap` predeterminado). Las etiquetas largas no se truncan: necesitan espacio o desplazamiento local proporcionado por la aplicación; en una tabla aumentan su anchura intrínseca y el wrapper permite scroll. Para explicaciones largas usa texto normal, no un badge comprimido ni una nueva variante dctcss.

`progress.dct-progress` requiere `max`, un nombre accesible mediante `aria-label` o `aria-labelledby` y, para progreso determinado, `value`. Admite los mismos cuatro estados. La aplicación actualiza `value` y el texto; no uses `.dct-is-loading`.

`.dct-avatar` admite `img` o `span` y tamaños small, medium y large. Si el nombre aparece junto al avatar, usa `alt=""` en imagen o `aria-hidden="true"` en iniciales; si aporta información, proporciona `alt`. Nunca lo uses como único nombre de una persona.

```html
<span class="dct-badge dct-is-success">Completado</span>
<span id="upload-progress-label">Carga, 45 %</span>
<progress class="dct-progress dct-is-info" id="upload-progress" max="100" value="45" aria-labelledby="upload-progress-label">45 %</progress>
<span class="dct-avatar dct-is-medium" aria-hidden="true">AL</span><span>Ada Lovelace</span>
```

### Dialog

Usa `dialog.dct-dialog` con nombre mediante `aria-label` o `aria-labelledby`. `.dct-dialog-header` contiene `.dct-dialog-title`; `.dct-dialog-body` y `.dct-dialog-actions` son partes directas del diálogo.

La aplicación abre el diálogo con `showModal()`, restablece y procesa `returnValue` y devuelve el foco al disparador al cerrar. Copia el marcado y el script de [Confirmación con diálogo](#confirmación-con-diálogo).

### Disclosure y accordion

`details.dct-disclosure` requiere `summary.dct-disclosure-summary` como primer hijo y `.dct-disclosure-content`. `open` fija el estado inicial. `.dct-accordion` agrupa uno o más disclosures, pero no impone exclusividad.

```html
<div class="dct-accordion">
  <details class="dct-disclosure" open>
    <summary class="dct-disclosure-summary">Requisitos</summary>
    <div class="dct-disclosure-content"><p>Permisos de administración.</p></div>
  </details>
</div>
```

No añadas roles, `tabindex` ni `aria-expanded` redundantes al `summary`. Para exclusividad nativa, comparte un `name` entre los `details` de un grupo y usa otro nombre para el siguiente. Sin soporte para `name`, los paneles funcionan de forma independiente. Consulta [Acordeones exclusivos por grupo](#acordeones-exclusivos-por-grupo).

### Popover

`.dct-popover` requiere `popover`, `id` y un botón `popovertarget` que apunte a ese id. El navegador aporta apertura, cierre, foco y light dismiss básicos.

```html
<button class="dct-button" type="button" popovertarget="account-popover">Detalles</button>
<div class="dct-popover" id="account-popover" popover>
  <strong>Cuenta profesional</strong>
  <p>Renovación: 14 de agosto.</p>
</div>
```

La aplicación gestiona datos, acciones y apertura programática. No uses popover para confirmaciones modales ni lo presentes como `.dct-dropdown`, que no existe.

## Referencia de formularios

### Estructura y controles

- `.dct-field`: `div` con label, control y ayuda.
- `.dct-field-group`: `div` que distribuye fields.
- `fieldset.dct-fieldset`: requiere `legend.dct-legend`.
- `label.dct-label`: asocia `for` con el `id` del control.
- `.dct-help`: `p` o `div` con `id`; enlaza las instrucciones necesarias desde el control con `aria-describedby`.
- `input.dct-input`: solo `text`, `email`, `password`, `search`, `url`, `tel`, `number`, `date`, `time`, `datetime-local`.
- `textarea.dct-textarea` y `select.dct-select`: controles nativos correspondientes.
- `label.dct-choice`: contiene directamente checkbox o radio; radios relacionados usan fieldset, legend y `name` común. Añade `.dct-is-chip` para resaltar la selección sin ocultar el control nativo.

Usa `required`, `readonly` y `disabled`, no sustitutos visuales. La aplicación define nombres, autocomplete, validación cliente/servidor, envío y persistencia.

### Error y éxito

Aplica `.dct-is-error` o `.dct-is-success` a `.dct-field`, nunca al control. Error requiere `aria-invalid="true"`, `aria-describedby` y mensaje visible asociado. Éxito rutinario no requiere live region.

```html
<div class="dct-field dct-is-error">
  <label class="dct-label" for="email">Correo</label>
  <input class="dct-input" id="email" name="email" type="email" aria-invalid="true" aria-describedby="email-error">
  <p class="dct-help" id="email-error">Introduce una dirección válida.</p>
</div>
```

Ante un envío rechazado, conserva los valores y la ayuda. Si hay un resumen de
errores, llévale el foco y enlaza cada mensaje al campo correspondiente.
Si el usuario corrige un campo, elimina su error obsoleto sin retirar la ayuda.
Consulta el [formulario de recuperación](#formulario-que-conserva-los-valores-al-fallar).

### Input group, switch y file

`.dct-input-group` requiere al menos `.dct-input` o `.dct-select`; `.dct-input-addon` solo va dentro del group y no sustituye label. Para un dominio parcial usa `type="text"`, porque `ejemplo.com` no es una URL absoluta:

```html
<div class="dct-field">
  <label class="dct-label" for="domain">Dominio del proyecto</label>
  <div class="dct-input-group">
    <span class="dct-input-addon">https://</span>
    <input class="dct-input" id="domain" name="domain" type="text" placeholder="ejemplo.com">
  </div>
</div>
```

`label.dct-switch` requiere un checkbox directo con `role="switch"`. `input.dct-file` solo admite `type="file"`; la aplicación comprueba formato, tamaño y contenido real.

```html
<label class="dct-switch"><input name="notifications" type="checkbox" role="switch"><span>Notificaciones</span></label>
<input class="dct-file" id="attachment" name="attachment" type="file" aria-label="Adjuntar archivo">
```

## Referencia de navegación

### Skip link, breadcrumb, tabs y paginación

`.dct-skip-link` es un enlace inicial a un destino existente y programáticamente enfocable.

```html
<a class="dct-skip-link" href="#main-content">Saltar al contenido</a>
<main id="main-content" tabindex="-1"><h1>Panel</h1></main>
```

`nav.dct-breadcrumb` requiere nombre accesible mediante `aria-label` o `aria-labelledby` y `ol.dct-breadcrumb-list`; cada `li.dct-breadcrumb-item` representa un nivel. Marca solo la página actual con `aria-current="page"`.

`nav.dct-tabs` requiere nombre mediante `aria-label` o `aria-labelledby` y `ul.dct-tabs-list`; `.dct-tab` solo se aplica a enlaces entre páginas. No uses roles de tab, `aria-selected` ni paneles dinámicos con esta API.

`nav.dct-pagination` requiere nombre mediante `aria-label` o `aria-labelledby` y `ul.dct-pagination-list`; `.dct-pagination-link` admite enlace o `span`. Usa `span role="link" aria-disabled="true"` para pasos no disponibles y `aria-current="page"` para la página actual. La aplicación genera URLs y datos.

### Navbar

`nav.dct-navbar` requiere nombre accesible mediante `aria-label` o `aria-labelledby`. `.dct-navbar-brand`, `.dct-navbar-toggle` y `.dct-navbar-menu` van dentro; `.dct-navbar-item` y `.dct-navbar-actions` van dentro del menú. El toggle requiere también `.dct-button`, `type="button"`, `aria-expanded` y `aria-controls` dirigido al `id` del menú. Aplica `.dct-is-inverse` únicamente al nav para una superficie oscura de alto contraste.

El menú empieza visible y el toggle oculto para funcionar sin JavaScript. La aplicación sincroniza `hidden` y `aria-expanded` al iniciar, activar y cruzar `64rem`. Copia el marcado y el script de [Navbar interactiva](#navbar-interactiva).

Personaliza juntos `--dct-navbar-inverse-background`, `--dct-navbar-inverse-text`, `--dct-navbar-inverse-text-muted` y `--dct-navbar-inverse-hover`. Comprueba marca, enlaces, enlace actual, botones, hover y foco en claro y oscuro.

Los botones loading conservan el texto accesible aunque esté oculto visualmente. Dentro de la navbar inversa, los spinners neutros y secundarios usan `--dct-navbar-inverse-text`; primary y danger conservan sus tokens de contraste propios. Mantén `disabled` y `aria-busy="true"` mientras la aplicación ejecuta la acción.

### Menu

`nav.dct-menu` requiere nombre accesible mediante `aria-label` o `aria-labelledby` y `ul.dct-menu-list`; cada `.dct-menu-item` es un enlace dentro de la lista. Usa `aria-current="page"` en un solo enlace. No uses botones ni conviertas el menú en dropdown.

## Referencia de utilidades

Usa `.dct-min-w-0` para permitir que un hijo se encoja, `.dct-break-anywhere` para URL largas y `.dct-tabular-nums` para alinear cifras sin cambiar la alineación del párrafo. `.dct-items-end`, `.dct-justify-center` y `.dct-justify-end` ajustan la alineación; `.dct-col-full` abarca todas las columnas explícitas. `.dct-overflow-x-auto` y `.dct-overflow-y-auto` habilitan desplazamiento por eje; acota la dimensión y comprueba el foco.

```html
<div class="dct-grid dct-items-end">
  <div class="dct-min-w-0 dct-break-anywhere">documentos.inventario.ejemplo.org</div>
  <div class="dct-cluster dct-justify-end dct-tabular-nums">2026 · 48 documentos</div>
  <div class="dct-col-full dct-overflow-x-auto" role="region" aria-label="Código de archivo" tabindex="0">
    <pre>archivo-2026-12-23-inventario-consolidado</pre>
  </div>
</div>
```

Display: `.dct-block`, `.dct-inline`, `.dct-flex`, `.dct-inline-flex`, `.dct-hidden`.

Texto: `.dct-text-start`, `.dct-text-center`, `.dct-text-end`, `.dct-text-muted`.

Gap: `.dct-gap-1`, `.dct-gap-2`, `.dct-gap-3`, `.dct-gap-4`, `.dct-gap-5`, `.dct-gap-6`.

Padding: `.dct-p-0`, `.dct-p-1`, `.dct-p-2`, `.dct-p-3`, `.dct-p-4`, `.dct-p-5`, `.dct-p-6`.

Margen lógico inferior: `.dct-mb-0`, `.dct-mb-1`, `.dct-mb-2`, `.dct-mb-3`, `.dct-mb-4`, `.dct-mb-5`, `.dct-mb-6`.

Flex: `.dct-items-center`, `.dct-justify-between`, `.dct-wrap`, `.dct-grow`; no establecen `display`.

Ancho y overflow: `.dct-w-full`, `.dct-max-w-full`, `.dct-overflow-auto`, `.dct-overflow-hidden`. Una región desplazable relevante debe ser enfocable y nombrada; no recortes controles o contenido necesario.

Accesibilidad: `.dct-sr-only` oculta visualmente sin retirar del árbol accesible. `.dct-hidden` usa `display: none`. El atributo HTML `hidden` mantiene ocultos los componentes incluso si cambia el ancho de pantalla. Retíralo para mostrarlos. Se exceptúa `hidden="until-found"` para permitir la búsqueda nativa donde esté disponible.

Display responsive mobile-first:

- Desde `40rem`: `.dct-sm-block`, `.dct-sm-inline`, `.dct-sm-flex`, `.dct-sm-inline-flex`, `.dct-sm-hidden`.
- Desde `64rem`: `.dct-md-block`, `.dct-md-inline`, `.dct-md-flex`, `.dct-md-inline-flex`, `.dct-md-hidden`.
- Desde `80rem`: `.dct-lg-block`, `.dct-lg-inline`, `.dct-lg-flex`, `.dct-lg-inline-flex`, `.dct-lg-hidden`.

Solo display tiene una familia de utilidades responsive. Para mostrar desde `md`, combina `class="dct-hidden dct-md-block"`; para ocultar desde `md`, combina un display base con `.dct-md-hidden`.

## Referencia de atributos estables

Esta sección cubre exclusivamente atributos que dctcss requiere o restringe. No prohíbe otros atributos HTML válidos: conserva `type`, `name`, `autocomplete`, `action`, `accept` y cualquier otro atributo semántico necesario para el elemento y el flujo de aplicación.

- Tema: `data-dct-theme="light|dark"`.
- Densidad: `data-dct-density="compact"`; sin atributo se usa densidad cómoda.
- Estados nativos: `disabled`, `readonly`, `required`, `hidden`, `open`.
- Relaciones y alternativas: `href`, `id`, `for`, `alt`, `tabindex="0|-1"`.
- Nombres y descripciones: `aria-label`, `aria-labelledby`, `aria-describedby`, `aria-hidden="true"`.
- Estados ARIA: `aria-disabled="true"`, `aria-busy="true"`, `aria-invalid="true"`, `aria-current="page"`, `aria-expanded="true|false"`, `aria-pressed="true|false"`, `aria-controls`.
- Tablas: `scope="col|row"`; la aplicación puede mantener `aria-sort="ascending|descending|none|other"`.
- Roles usados por contratos: `role="alert|img|region|status|switch"`.
- Nativos avanzados: `method="dialog"`, `popover`, `popovertarget`, `max`, `value`.

No todos los atributos inventariados se aplican a todos los componentes. Sigue el contrato de cada sección, usa identificadores únicos y completa el HTML con sus atributos semánticos ordinarios.
