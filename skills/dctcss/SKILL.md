---
name: dctcss
description: Usa dctcss 1.6.9 para construir aplicaciones web con su API CSS estable, accesible y legible por agentes.
---

# dctcss 1.6.9

Usa esta skill para generar marcado con dctcss. El framework solo aporta CSS: la aplicación controla datos, validación, estado interactivo, foco y navegación.

La unidad instalable es la carpeta completa `skills/dctcss/`, incluidos `SKILL.md`, `LICENSE` y `references/`. Copiar solo este Markdown es una instalación incompleta.

## Flujo operativo

1. Lee las reglas de decisión de esta skill antes de generar marcado.
2. Para una pantalla nueva, sigue «Diseña desde la tarea». Si te piden revisar o pulir una existente, sigue «Revisa o pule una pantalla». Para cualquier otra edición, conserva el sistema visual, la estructura y los flujos que el encargo no pida cambiar. Después elige elementos semánticos, layouts, componentes y estados.
3. Usa el inventario `references/dctcss-api.json` (`schemaVersion: 2`) para confirmar qué API existe y qué marcado exige. No necesitas leerlo completo para tareas pequeñas.
4. Consulta `references/RECIPES.md` para composiciones completas y `references/CHANGELOG.md` antes de actualizar una versión instalada.
5. Valida el HTML con el CLI de la distribución cuando esté disponible. Si te falta, puedes obtener `dctcss-validate.php` de la [release de GitHub](https://github.com/doblejou/dctcss/releases) correspondiente a tu versión. Desde la carpeta de la skill, ejecuta `php ruta/al/dctcss-validate.php --manifest references/dctcss-api.json ruta/al/html`.
6. Ejecuta el checklist de salida antes de entregar el resultado.

## Diseña desde la tarea

Antes de elegir un layout, completa esta frase con lo que sabes del proyecto: **«Quien viene a [tarea] necesita ver [objeto principal] para poder [acción]»**. Decide qué debe aparecer primero y dónde debe estar la acción. Conserva la marca y la jerarquía visual del proyecto cuando ya existan. Compón con el HTML y los tokens disponibles; los estilos específicos pertenecen a la aplicación.

- **Pantalla de trabajo:** da prioridad a aquello que se consulta o modifica: una cola, tabla, agenda o formulario. Si la tarea es desbloquear pedidos, muestra qué los retiene y qué se puede hacer por cada uno. Usa cifras de resumen solo si ayudan a decidir; un saludo y tres indicadores no son un punto de partida obligatorio.
- **Página pública:** muestra lo que el visitante viene a consultar o usar, y pon la acción en su contexto. Para reservar una clase, el horario y las plazas disponibles pueden llevar la página. Para descargar una herramienta, un ejemplo de su salida puede explicar más que tres bloques de ventajas.

Si hay dos flujos plausibles, compara qué decisión facilita cada composición. Una cola por hora ayuda a quien resuelve todos los pedidos; agrupar por causa ayuda si distintos equipos se los reparten. Consulta «Cola o grupos para pedidos retenidos» en `references/RECIPES.md`.

**Primer pantallazo:** abre la pantalla al ancho móvil objetivo, sin desplazarla. Comprueba si se ve el primer dato que permite decidir y dónde actuar: el bloqueo y el enlace del primer pedido, el primer ajuste editable o el horario y el itinerario de una visita. Si quedan debajo de una cabecera decorativa, acorta la cabecera. Con zoom o texto ampliado, conserva el orden y deja que se desplace el contenido; no fuerces que quepa recortándolo.

**Datos y errores:** para una región que consulta datos, diseña a la vez la
carga, el vacío, el error recuperable y el resultado. Si hay filtros, distingue
entre «no hay registros» y «no coinciden los filtros»: cada caso tiene una
salida diferente. Usa la [cola de pedidos](references/RECIPES.md#cola-de-pedidos-cuatro-estados)
para componerlo con los componentes existentes.

### Ficha visual de la aplicación

Busca primero los tokens, estilos o documentos de diseño del proyecto. Si ya establecen una identidad, úsala como ficha y conserva sus decisiones. Si partes de cero y vas a diseñar varias pantallas, puedes anotar estas cuatro decisiones en un documento propio del proyecto:

| Decisión | Qué anotar |
|---|---|
| Tipografía | Familia existente o de sistema y cómo se distinguen título, texto y datos. |
| Densidad | Dónde conviene la densidad cómoda y qué zonas de trabajo necesitan la compacta. |
| Color | Qué indica el acento y cómo se distinguen los estados también mediante texto. |
| Superficies | Qué puede separarse con espacio o una línea y cuándo hace falta una tarjeta. |

Usa la ficha para mantener coherencia entre pantallas, no para repetir el layout. Documenta solo decisiones que la aplicación vaya a reutilizar.

### Señales de diseño genérico

| Si aparece por costumbre | Prueba esto |
|---|---|
| Una fila de tarjetas de aspecto idéntico | Usa una tabla si hay que comparar, una lista si importa el orden o una tarjeta si el contenido merece un bloque independiente. |
| Una etiqueta decorativa encima de cada título o una palabra resaltada sin motivo | Escribe un título que nombre el contenido. Conserva la fecha, el estado o la categoría cuando aporten información propia. |
| Indicadores, sombras o acentos que compiten con la tarea | Destaca el dato que cambia la siguiente decisión y reserva el énfasis para las acciones y estados que lo necesitan. Usa espacio o un separador antes de añadir otro recuadro. |
| Botones como «Ver más» o «Continuar» en lugares intercambiables | Nombra el destino o la acción cuando se conozca: «Revisar inventario» o «Reintentar carga». |

Usa los nombres, datos e imágenes que aporta el proyecto. Si faltan, omite la afirmación o identifica los datos como ejemplo. No inventes métricas, testimonios ni confirmaciones: si un envío no está conectado, deja claro qué hace la demo y no muestres un éxito. Si no hay imágenes, deja que lo útil lleve la página: muestra el horario, un ejemplo o el itinerario antes de ocupar el primer pantallazo con una ilustración.

**Test del intercambio:** imagina la pantalla con el nombre de otro producto. Si la composición, los títulos y las acciones siguen encajando igual, cambia al menos una decisión que importe para la tarea, como qué aparece primero o dónde se actúa. La navegación y los controles familiares pueden seguir siéndolo; variar solo el color no resuelve el problema.

## Revisa o pule una pantalla

Si el encargo es una auditoría, entrega los hallazgos sin editar archivos. Si te piden pulir la pantalla, aplica cambios locales dentro del sistema visual existente; si hace falta recomponerla, explica por qué antes de ampliar el alcance.

1. **Mira la pantalla como llega al usuario.** Revisa el primer pantallazo y el resto en móvil y escritorio. Antes de leer el código, identifica para qué sirve, dónde empezarías y qué parte parece intercambiable con cualquier otra pantalla. Si solo tienes el código, distingue lo que verificaste de lo que requeriría verla en navegador.
2. **Prioriza hasta tres hallazgos.** Empieza por los que impidan ver información o completar la tarea. Si un encabezado promocional deja la primera fila de trabajo fuera de vista en móvil, reduce el encabezado. Si un rótulo, un icono o una ilustración solo repiten lo que ya dice el título, prueba a quitarlos. Para cada hallazgo, indica dónde aparece, en qué tamaño ocurre si es relevante y qué cambio concreto lo resolvería. Señala una decisión que merezca conservarse.
3. **Si vas a editar, anota primero lo que debe seguir funcionando.** Conserva destinos, datos, formularios (incluidos su método, nombres y estados), acciones, selectores usados por scripts y pruebas, y recorrido del foco. Un dato informativo no se convierte en un control editable para rellenar la interfaz: comprueba que la aplicación admite el cambio. Usa los tokens y patrones del proyecto antes de añadir estilos propios.
4. **Compara el antes y el después.** Comprueba en ambos tamaños que la tarea es más clara y que los recorridos afectados siguen funcionando. Ejecuta las pruebas disponibles y el validador para el HTML resultante cuando corresponda. Indica qué se verificó en navegador.

En un rediseño con rutas dinámicas, registra enlaces, formularios (destino,
método y campos) y selectores de prueba antes de editar. Compara los mismos
recorridos y estados al terminar. Si la aplicación genera HTML en el cliente,
valida el DOM renderizado y vuelve a comprobarlo tras interacciones relevantes:
un inventario detecta pérdidas de marcado, pero no verifica los comportamientos.

## Matriz de decisión

| Necesidad | Elección |
|---|---|
| Acción | `button.dct-button` |
| Navegación | Enlace real, opcionalmente `a.dct-button` |
| Flujo vertical | `.dct-stack` |
| Fila que envuelve | `.dct-cluster` |
| Columnas autoajustables | `.dct-grid` |
| Contenido independiente | `article.dct-card` |
| Feedback estático | Message nombrado sin live region |
| Feedback dinámico no urgente | `role="status"` |
| Error dinámico urgente | `role="alert"` |
| Datos tabulares | Tabla nativa dentro de `.dct-table-wrap` |
| Tabla con profundidad visual | `.dct-table-wrap.dct-is-elevated` |
| Navbar sobre superficie oscura | `.dct-navbar.dct-is-inverse` |
| Navegación entre páginas | Breadcrumb, tabs de enlaces o pagination |
| Disclosure | `details.dct-disclosure` |
| Modal | `dialog.dct-dialog` controlado por la aplicación |
| Título destacado único | `.dct-display` |
| Título de página o sección | `.dct-title` |
| Introducción asociada | `.dct-subtitle` |
| Metadato breve | `.dct-meta` |
| Zona de muchos controles | `data-dct-density="compact"` en su ancestro |
| Acción solo con icono | `.dct-button.dct-is-icon-only` con nombre accesible |
| Sombra de botón solo al pasar el cursor | `.dct-button.dct-is-hover-elevated` |

## Inclusión y nombres

Incluye una sola variante:

```html
<link rel="stylesheet" href="/ruta/a/dct.min.css">
```

Usa `dct.css` para depuración. Carga las personalizaciones después y nunca edites artefactos generados.

Toda API propia lleva `dct-`: clases `.dct-*`, tokens `--dct-*`, atributos `data-dct-theme` y `data-dct-density`, y animación `dct-spin`. No atribuyas al framework clases genéricas ni nombres fuera del inventario.

## Recetas autoritativas

Las clases `app-*`, el CSS y los scripts de `references/RECIPES.md` pertenecen a la aplicación. Usa esas composiciones para toolbar, encabezado de página, KPI, panel, lista de actividad y empty state: no existen `.dct-toolbar`, `.dct-page-header`, `.dct-kpi`, `.dct-panel`, `.dct-activity-list` ni `.dct-empty-state`.

Para detectar actualizaciones, compara la versión instalada con el campo `version` de `/release.json`. Revisa después `references/CHANGELOG.md` o `/changelog.html` y ejecuta las pruebas de la aplicación antes de sustituir el CSS. Las URLs `/downloads/*` son `latest`: no actualices automáticamente producción ni las trates como artefactos históricos inmutables.

## Tokens y temas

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

## Layout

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

Cuando un resumen deba responder al ancho de un panel en lugar del viewport, consulta «Resumen por contenedor» en `references/RECIPES.md`. El CSS `app-*` pertenece a la aplicación.

## Componentes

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

Loading requiere `aria-busy="true"`, texto accesible y bloqueo real. Usa `disabled` en botones. Un enlace temporalmente no disponible conserva su destino, usa `aria-disabled="true"` y `tabindex="-1"`, y la aplicación cancela todas sus activaciones:

```html
<a class="dct-button" href="/informe" aria-disabled="true" tabindex="-1">Informe no disponible</a>
<script>
  document.querySelectorAll('a[aria-disabled="true"]').forEach((link) => {
    link.addEventListener("click", (event) => event.preventDefault());
  });
</script>
```

No confíes en `pointer-events`: no protege activación programática ni handlers de aplicación.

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

`.dct-card` admite `article` o `div` y requiere `.dct-card-body`. `.dct-card-media` es hermana opcional del body. Dentro del body usa `.dct-card-title`, `.dct-card-subtitle`, `.dct-card-content` y `.dct-card-actions`; actions requiere también `.dct-cluster`. Su modificador propio es `.dct-is-elevated`.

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
[tabla móvil con identidad de fila](references/RECIPES.md#tabla-móvil-con-identidad-de-fila).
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

La aplicación abre el diálogo con `showModal()`, restablece y procesa `returnValue` y devuelve el foco al disparador al cerrar. Copia el marcado y el script de «Confirmación con diálogo» en `references/RECIPES.md`.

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

No añadas roles, `tabindex` ni `aria-expanded` redundantes al `summary`. Para exclusividad nativa, comparte un `name` entre los `details` de un grupo y usa otro nombre para el siguiente. Sin soporte para `name`, los paneles funcionan de forma independiente. Consulta «Acordeones exclusivos por grupo» en `references/RECIPES.md`.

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

## Formularios

### Estructura y controles

- `.dct-field`: `div` con label, control y ayuda.
- `.dct-field-group`: `div` que distribuye fields.
- `fieldset.dct-fieldset`: requiere `legend.dct-legend`.
- `label.dct-label`: asocia `for` con el `id` del control.
- `.dct-help`: `p` o `div` con `id`; enlaza las instrucciones necesarias desde el control con `aria-describedby`.
- `input.dct-input`: solo `text`, `email`, `password`, `search`, `url`, `tel`, `number`, `date`, `time`, `datetime-local`.
- `textarea.dct-textarea` y `select.dct-select`: controles nativos correspondientes.
- `label.dct-choice`: contiene directamente checkbox o radio; radios relacionados usan fieldset, legend y `name` común.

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
Consulta el [formulario de recuperación](references/RECIPES.md#formulario-que-conserva-los-valores-al-fallar).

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

## Navegación

### Skip link, breadcrumb, tabs y paginación

`.dct-skip-link` es un enlace inicial a un destino existente y programáticamente enfocable.

```html
<a class="dct-skip-link" href="#main-content">Saltar al contenido</a>
<main id="main-content" tabindex="-1"><h1>Panel</h1></main>
```

`nav.dct-breadcrumb` requiere nombre accesible mediante `aria-label` o `aria-labelledby` y `ol.dct-breadcrumb-list`; cada `li.dct-breadcrumb-item` representa un nivel. Marca solo la página actual con `aria-current="page"`.

`nav.dct-tabs` requiere nombre mediante `aria-label` o `aria-labelledby` y `ul.dct-tabs-list`; `.dct-tab` solo se aplica a enlaces entre páginas. No uses roles de tab, `aria-selected` ni paneles dinámicos con esta API.

`nav.dct-pagination` requiere nombre mediante `aria-label` o `aria-labelledby` y `ul.dct-pagination-list`; `.dct-pagination-link` admite enlace o `span`. Usa `span aria-disabled="true"` para pasos no disponibles y `aria-current="page"` para la página actual. La aplicación genera URLs y datos.

### Navbar

`nav.dct-navbar` requiere nombre accesible mediante `aria-label` o `aria-labelledby`. `.dct-navbar-brand`, `.dct-navbar-toggle` y `.dct-navbar-menu` van dentro; `.dct-navbar-item` y `.dct-navbar-actions` van dentro del menú. El toggle requiere también `.dct-button`, `type="button"`, `aria-expanded` y `aria-controls` dirigido al `id` del menú. Aplica `.dct-is-inverse` únicamente al nav para una superficie oscura de alto contraste.

El menú empieza visible y el toggle oculto para funcionar sin JavaScript. La aplicación sincroniza `hidden` y `aria-expanded` al iniciar, activar y cruzar `64rem`. Copia el marcado y el script de «Navbar interactiva» en `references/RECIPES.md`.

Personaliza juntos `--dct-navbar-inverse-background`, `--dct-navbar-inverse-text`, `--dct-navbar-inverse-text-muted` y `--dct-navbar-inverse-hover`. Comprueba marca, enlaces, enlace actual, botones, hover y foco en claro y oscuro.

Los botones loading conservan el texto accesible aunque esté oculto visualmente. Dentro de la navbar inversa, los spinners neutros y secundarios usan `--dct-navbar-inverse-text`; primary y danger conservan sus tokens de contraste propios. Mantén `disabled` y `aria-busy="true"` mientras la aplicación ejecuta la acción.

### Menu

`nav.dct-menu` requiere nombre accesible mediante `aria-label` o `aria-labelledby` y `ul.dct-menu-list`; cada `.dct-menu-item` es un enlace dentro de la lista. Usa `aria-current="page"` en un solo enlace. No uses botones ni conviertas el menú en dropdown.

## Utilidades

Display: `.dct-block`, `.dct-inline`, `.dct-flex`, `.dct-inline-flex`, `.dct-hidden`.

Texto: `.dct-text-start`, `.dct-text-center`, `.dct-text-end`, `.dct-text-muted`.

Gap: `.dct-gap-1`, `.dct-gap-2`, `.dct-gap-3`, `.dct-gap-4`, `.dct-gap-5`, `.dct-gap-6`.

Padding: `.dct-p-0`, `.dct-p-1`, `.dct-p-2`, `.dct-p-3`, `.dct-p-4`, `.dct-p-5`, `.dct-p-6`.

Margen lógico inferior: `.dct-mb-0`, `.dct-mb-1`, `.dct-mb-2`, `.dct-mb-3`, `.dct-mb-4`, `.dct-mb-5`, `.dct-mb-6`.

Flex: `.dct-items-center`, `.dct-justify-between`, `.dct-wrap`, `.dct-grow`; no establecen `display`.

Ancho y overflow: `.dct-w-full`, `.dct-max-w-full`, `.dct-overflow-auto`, `.dct-overflow-hidden`. Una región desplazable relevante debe ser enfocable y nombrada; no recortes controles o contenido necesario.

Accesibilidad: `.dct-sr-only` oculta visualmente sin retirar del árbol accesible. `.dct-hidden` usa `display: none` y no es equivalente.

Display responsive mobile-first:

- Desde `40rem`: `.dct-sm-block`, `.dct-sm-inline`, `.dct-sm-flex`, `.dct-sm-inline-flex`, `.dct-sm-hidden`.
- Desde `64rem`: `.dct-md-block`, `.dct-md-inline`, `.dct-md-flex`, `.dct-md-inline-flex`, `.dct-md-hidden`.
- Desde `80rem`: `.dct-lg-block`, `.dct-lg-inline`, `.dct-lg-flex`, `.dct-lg-inline-flex`, `.dct-lg-hidden`.

Solo display tiene una familia de utilidades responsive. El modificador de botón `.dct-is-fullwidth-mobile` es la única excepción específica de componente. Para mostrar desde `md`, combina `class="dct-hidden dct-md-block"`; para ocultar desde `md`, combina un display base con `.dct-md-hidden`.

## Atributos estables

Esta sección cubre exclusivamente atributos que dctcss requiere o restringe. No prohíbe otros atributos HTML válidos: conserva `type`, `name`, `autocomplete`, `action`, `accept` y cualquier otro atributo semántico necesario para el elemento y el flujo de aplicación.

- Tema: `data-dct-theme="light|dark"`.
- Densidad: `data-dct-density="compact"`; sin atributo se usa densidad cómoda.
- Estados nativos: `disabled`, `readonly`, `required`, `hidden`, `open`.
- Relaciones y alternativas: `href`, `id`, `for`, `alt`, `tabindex="0|-1"`.
- Nombres y descripciones: `aria-label`, `aria-labelledby`, `aria-describedby`, `aria-hidden="true"`.
- Estados ARIA: `aria-disabled="true"`, `aria-busy="true"`, `aria-invalid="true"`, `aria-current="page"`, `aria-expanded="true|false"`, `aria-controls`.
- Tablas: `scope="col|row"`; la aplicación puede mantener `aria-sort="ascending|descending|none|other"`.
- Roles usados por contratos: `role="alert|img|region|status|switch"`.
- Nativos avanzados: `method="dialog"`, `popover`, `popovertarget`, `max`, `value`.

No todos los atributos inventariados se aplican a todos los componentes. Sigue el contrato de cada sección, usa identificadores únicos y completa el HTML con sus atributos semánticos ordinarios.

## Checklist obligatorio de salida

Antes de devolver código, comprueba:

- Toda clase, modificador, token y atributo `data-dct-*` aparece en `references/dctcss-api.json`.
- Cada parte tiene sus clases base, ancestros e hijos requeridos.
- Las acciones usan `button`; la navegación usa enlaces con `href` real.
- Existen labels, captions, legends, nombres accesibles y relaciones ARIA cuando corresponden.
- Los estados no dependen solo del color.
- `disabled`, `readonly`, `required`, `open` y otros estados nativos no se sustituyen por clases visuales.
- El contenido tolera móvil, zoom y texto largo. Comprueba contraste en ambos temas, teclado, foco visible y movimiento reducido.
- Recorre con Tab también los elementos detrás de barras fijas o dentro de regiones con desplazamiento. Comprueba que se ven el foco y el texto, y que el foco contrasta con la superficie real de tarjetas, paneles y elementos emergentes.
- Si se ha diseñado una pantalla nueva, la tarea se reconoce en los títulos, el contenido que destaca y la acción disponible; la pantalla supera el test del intercambio.
- Si se pudo revisar una pantalla nueva en móvil, el primer dato útil y la acción o su entrada tienen prioridad sobre la cabecera decorativa.
- La aplicación implementa los comportamientos que CSS no puede mantener.
- El validador de contratos termina sin errores cuando está disponible. Comprueba por separado la validez del HTML, la accesibilidad y el comportamiento en navegador.
- Solo se enlaza una variante CSS.
