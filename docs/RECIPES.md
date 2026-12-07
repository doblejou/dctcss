# Recetas dctcss 1.6.9

Toda API dctcss usada en estas recetas pertenece al inventario estable. Algunas composiciones incluyen CSS o JavaScript de aplicación identificado expresamente y sin prefijo `dct-`. Los atributos HTML ordinarios como `type`, `name`, `autocomplete`, `action` o `accept` siguen siendo necesarios cuando la semántica y la aplicación los requieran; el inventario de atributos del manifiesto no es una lista blanca de HTML.

Las clases `app-*` de las recetas siguientes pertenecen a la aplicación y no son API estable de dctcss. Copia también su CSS cuando adaptes una composición.

## Formulario completo

La aplicación procesa el envío y valida de nuevo los datos en el servidor.

```html
<form action="/contacto" method="post">
  <fieldset class="dct-fieldset">
    <legend class="dct-legend">Solicitud de contacto</legend>
    <div class="dct-field-group">
      <div class="dct-field">
        <label class="dct-label" for="contact-name">Nombre</label>
        <input class="dct-input" id="contact-name" name="name" type="text" autocomplete="name" required>
      </div>
      <div class="dct-field">
        <label class="dct-label" for="contact-email">Correo electrónico</label>
        <input class="dct-input" id="contact-email" name="email" type="email" autocomplete="email" required>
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
    <div class="dct-cluster">
      <button class="dct-button dct-is-primary" type="submit">Enviar solicitud</button>
      <button class="dct-button" type="reset">Limpiar</button>
    </div>
  </fieldset>
</form>
```

Para mostrar un error, aplica `.dct-is-error` al `.dct-field` y sincroniza en el control `aria-invalid="true"`, `aria-describedby` y un `.dct-help` visible con el id referenciado.

## Tabla responsive

El wrapper conserva acceso por teclado cuando la tabla necesita desplazamiento horizontal. La aplicación es responsable de ordenar, paginar o seleccionar datos.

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

Usa `dl` para pares de etiqueta y valor. Las clases `app-*` y este CSS pertenecen a la aplicación: no son API de dctcss. Los tokens públicos mantienen la composición alineada con el tema.

```css
.app-compact-list {
  margin: 0;
}

.app-compact-list__row {
  align-items: baseline;
  border-block-end: 1px solid var(--dct-color-border);
  display: grid;
  gap: var(--dct-space-3);
  grid-template-columns: minmax(0, 1fr) auto;
  padding-block: var(--dct-space-2);
}

.app-compact-list__row:last-child {
  border-block-end: 0;
}

.app-compact-list dt {
  font-weight: 700;
}

.app-compact-list dd {
  margin: 0;
  overflow-wrap: anywhere;
  text-align: end;
}
```

```html
<dl class="app-compact-list">
  <div class="app-compact-list__row">
    <dt>Categoría</dt>
    <dd>Servicios</dd>
  </div>
  <div class="app-compact-list__row">
    <dt>Importe</dt>
    <dd>128,00 EUR</dd>
  </div>
  <div class="app-compact-list__row">
    <dt>Estado</dt>
    <dd>Confirmado</dd>
  </div>
</dl>
```

Mantén cada `dt` y `dd` dentro del mismo contenedor y conserva el orden etiqueta-valor. Si esta composición se repite en varias aplicaciones podrá evaluarse como componente estable; no la trates todavía como `.dct-*`.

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

Los KPI son artículos de aplicación compuestos con card; sus clases `app-*` no son API de dctcss y no existe una clase `.dct-kpi`. Mantén una etiqueta textual para que el significado no dependa del tamaño o el color.

```css
.app-dashboard {
  display: grid;
  gap: var(--dct-space-6);
}

.app-kpi-grid {
  display: grid;
  gap: var(--dct-space-4);
  grid-template-columns: repeat(auto-fit, minmax(min(100%, 13rem), 1fr));
}

.app-kpi__value {
  font-size: var(--dct-font-size-2xl);
  font-weight: var(--dct-font-weight-bold);
  line-height: var(--dct-line-height-tight);
}
```

```html
<main class="app-dashboard dct-container">
  <header class="dct-stack">
    <p class="dct-meta">Actualizado hoy a las 09:30</p>
    <h1 class="dct-title">Resumen operativo</h1>
  </header>
  <section class="app-kpi-grid" aria-label="Indicadores principales">
    <div class="app-kpi dct-card"><div class="dct-card-body"><p class="dct-meta">Proyectos activos</p><p class="app-kpi__value">24</p><p class="dct-card-content">Tres requieren atención esta semana.</p></div></div>
    <div class="app-kpi dct-card"><div class="dct-card-body"><p class="dct-meta">Entregas en plazo</p><p class="app-kpi__value">92 %</p><p class="dct-card-content">Dos puntos más que el mes anterior.</p></div></div>
    <div class="app-kpi dct-card"><div class="dct-card-body"><p class="dct-meta">Revisiones abiertas</p><p class="app-kpi__value">7</p><p class="dct-card-content">La revisión más antigua lleva cuatro días.</p></div></div>
  </section>
  <section class="dct-stack" aria-labelledby="dashboard-work-title">
    <h2 class="dct-title" id="dashboard-work-title">Trabajo prioritario</h2>
    <aside class="dct-message dct-is-warning" aria-labelledby="dashboard-warning-title"><div class="dct-message-body"><p class="dct-message-title" id="dashboard-warning-title">Una entrega está bloqueada</p><p class="dct-message-content">Atlas necesita aprobación legal antes del viernes.</p></div></aside>
  </section>
</main>
```

## Empty state con acción opcional

El empty state es una composición `app-*`. Si no existe una acción útil, omite el último párrafo en lugar de añadir un botón inerte.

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

Si colocas las dos versiones en columnas adaptables, comprueba que las leyendas siguen dentro de su columna al ampliar el texto y reducir la ventana. Si una leyenda conserva la anchura anterior al redimensionar en WebKit, aplica `inline-size: auto` a las leyendas de esa comparación desde el CSS de aplicación.

```html
<section class="dct-stack" data-dct-density="compact" aria-labelledby="polished-settings-title">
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

El panel y su toolbar son composición de aplicación. El `fieldset` mantiene un nombre de grupo y el cluster permite que controles y acciones envuelvan sin una cuadrícula rígida.

```css
.app-filter-panel {
  background: var(--dct-color-surface);
  border: 1px solid var(--dct-color-border-subtle);
  border-radius: var(--dct-radius-lg);
  padding: var(--dct-panel-padding);
}

.app-filter-toolbar {
  align-items: end;
  display: flex;
  flex-wrap: wrap;
  gap: var(--dct-space-4);
}

.app-filter-toolbar .dct-field {
  flex: 1 1 12rem;
}
```

```html
<form class="app-filter-panel" action="/pedidos" method="get">
  <fieldset class="dct-fieldset">
    <legend class="dct-legend">Filtrar pedidos</legend>
    <div class="app-filter-toolbar">
      <div class="dct-field">
        <label class="dct-label" for="filter-status">Estado</label>
        <select class="dct-select" id="filter-status" name="status"><option value="">Todos</option><option value="open">Abiertos</option></select>
      </div>
      <div class="dct-field">
        <label class="dct-label" for="filter-query">Buscar</label>
        <input class="dct-input" id="filter-query" name="query" type="search">
      </div>
      <div class="dct-cluster">
        <button class="dct-button dct-is-primary" type="submit">Aplicar filtros</button>
        <a class="dct-button" href="/pedidos">Limpiar</a>
      </div>
    </div>
  </fieldset>
</form>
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
  overflow-wrap: anywhere;
}

.app-resumen-entrega dd
{
  margin-inline-start: 0;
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
  <div class="app-panel-entrega app-panel-lateral">
    <dl class="app-resumen-entrega">
      <div><dt>Pedido</dt><dd>Atlas</dd></div>
      <div><dt>Destino</dt><dd>Almacén de suministros del norte</dd></div>
    </dl>
  </div>
  <div class="app-panel-entrega">
    <dl class="app-resumen-entrega">
      <div><dt>Pedido</dt><dd>Boreal</dd></div>
      <div><dt>Destino</dt><dd>Centro de distribución regional</dd></div>
    </dl>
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
  <div class="dct-disclosure-content" id="cola-datos" tabindex="-1">
    <ol class="dct-stack">
      <li><a href="#cola-pedido-142">Pedido 142</a>: falta inventario. Sale a las <time datetime="11:00">11:00</time>.</li>
      <li><a href="#cola-pedido-145">Pedido 145</a>: falta confirmar el domicilio. Sale a las <time datetime="12:30">12:30</time>.</li>
    </ol>
    <dl>
      <dt id="cola-pedido-142" tabindex="-1">Pedido 142</dt><dd>Revisar el stock del lote antes de preparar el envío.</dd>
      <dt id="cola-pedido-145" tabindex="-1">Pedido 145</dt><dd>Confirmar la calle y el número con el cliente.</dd>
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
a un GET de confirmación. Usa la protección de formularios del proyecto.

```html
<form class="dct-stack app-recovery-form" action="/perfil/contacto" method="post">
  <div class="dct-message dct-is-danger" role="group" aria-labelledby="contact-error-title" tabindex="-1">
    <div class="dct-message-body">
      <h3 id="contact-error-title" class="dct-message-title">No se pudo guardar el contacto</h3>
      <ul><li><a href="#recovery-email">El correo ya está asociado a otro contacto</a></li></ul>
    </div>
  </div>
  <div class="dct-field">
    <label class="dct-label" for="recovery-name">Nombre</label>
    <input class="dct-input" id="recovery-name" name="name" type="text" value="Noa Vidal" autocomplete="name" required>
  </div>
  <div class="dct-field dct-is-error">
    <label class="dct-label" for="recovery-email">Correo electrónico</label>
    <input class="dct-input" id="recovery-email" name="email" type="email" value="noa@example.com"
      autocomplete="email" required aria-invalid="true" aria-describedby="recovery-email-help recovery-email-error">
    <p class="dct-help" id="recovery-email-help">Usaremos este correo para los avisos del contacto.</p>
    <p class="dct-help" id="recovery-email-error">Ya está asociado a otro contacto. Introduce uno diferente.</p>
  </div>
  <div class="dct-cluster"><button class="dct-button dct-is-primary" type="submit">Guardar contacto</button></div>
</form>
```

En la respuesta de error, enfoca el resumen una vez tras el envío (también si
se sustituye el HTML sin navegar). Sus enlaces llevan a los campos. Si mejoras
la validación con JS, revisa el campo después de que se haya usado; al corregir
el valor elimina el mensaje obsoleto, `aria-invalid`, la clase de error y solo
el ID de error de `aria-describedby`. Conserva la ayuda y el valor. Que
desaparezca un error obsoleto no confirma que el nuevo valor esté disponible.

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
<div class="app-order-table">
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
  <dl>
    <dt id="mobile-order-142" tabindex="-1">Pedido 142</dt><dd>Revisar el stock del lote.</dd>
    <dt id="mobile-order-145" tabindex="-1">Pedido 145</dt><dd>Confirmar el domicilio.</dd>
  </dl>
</div>
```
