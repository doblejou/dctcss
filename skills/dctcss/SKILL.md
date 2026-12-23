---
name: dctcss
description: Usa dctcss 1.8.0 para construir o rediseñar interfaces web con su API CSS, conservando por defecto la coherencia visual del proyecto.
---

# dctcss 1.8.0

Usa esta skill para generar marcado con dctcss. El framework solo aporta CSS: la aplicación controla datos, validación, estado interactivo, foco y navegación.

La unidad instalable es la carpeta completa `skills/dctcss/`, incluidos `SKILL.md`, `LICENSE` y `references/`. Copiar solo este Markdown es una instalación incompleta.

## Qué consultar

| Tarea | Consulta |
|---|---|
| Diseñar una pantalla | [Diseña desde la tarea](#diseña-desde-la-tarea) |
| Auditar o pulir una pantalla | [Revisa o pule una pantalla](#revisa-o-pule-una-pantalla) |
| Rediseñar una interfaz existente | [Rediseña la interfaz](#rediseña-la-interfaz) |
| Elegir un patrón | [Matriz de decisión](#matriz-de-decisión) y [recetas copiables](references/RECIPES.md) |
| Componer una página | [Layout](references/RECIPES.md#referencia-de-layout) y [utilidades](references/RECIPES.md#referencia-de-utilidades) |
| Escribir el marcado | [Componentes](references/RECIPES.md#referencia-de-componentes), [formularios](references/RECIPES.md#referencia-de-formularios) y [navegación](references/RECIPES.md#referencia-de-navegación) |
| Personalizar el aspecto | [Tokens, temas y densidad](references/RECIPES.md#referencia-de-tokens-temas-y-densidad) |
| Validar o actualizar | [Atributos](references/RECIPES.md#referencia-de-atributos-estables), [manifiesto](references/dctcss-api.json), [historial](references/CHANGELOG.md) y [checklist](#checklist-obligatorio-de-salida) |

## Flujo operativo

1. Lee las reglas de decisión de esta skill antes de generar marcado.
2. Antes de diseñar o modificar una pantalla, consulta las referencias visuales que indique el proyecto (por ejemplo, en `APP.md`). Si no las indica, revisa sus vistas equivalentes, plantillas, estilos y componentes compartidos. Mantén por defecto la coherencia visual de toda la web, incluidas las páginas públicas y las áreas privadas: reutiliza los estilos y componentes compartidos que correspondan a la función de cada elemento. Si el encargo pide expresamente una estética distinta, aplícala solo dentro del alcance solicitado.
3. Para una pantalla nueva, sigue «Diseña desde la tarea». Si te piden revisar o pulir una existente, sigue «Revisa o pule una pantalla». Para un rediseño explícito, sigue «Rediseña la interfaz». En las demás ediciones, conserva la estructura y los flujos que el encargo no pida cambiar. Después elige elementos semánticos, layouts, componentes y estados.
4. Usa el inventario `references/dctcss-api.json` (`schemaVersion: 2`) para confirmar qué API existe y qué marcado exige. No necesitas leerlo completo para tareas pequeñas.
5. Si el proyecto aún no tiene un patrón equivalente, usa `references/RECIPES.md` como punto de partida y adapta la receta a los estilos del proyecto. Consulta `references/CHANGELOG.md` antes de actualizar una versión instalada.
6. Valida el HTML con el CLI de la distribución cuando esté disponible. Si te falta, puedes obtener `dctcss-validate.php` de la [release de GitHub](https://github.com/doblejou/dctcss/releases) correspondiente a tu versión. Desde la carpeta de la skill, ejecuta `php ruta/al/dctcss-validate.php --manifest references/dctcss-api.json ruta/al/html`.
7. Ejecuta el checklist de salida antes de entregar el resultado.

## Diseña desde la tarea

Antes de elegir un layout, completa esta frase con lo que sabes del proyecto: **«Quien viene a [tarea] necesita ver [objeto principal] para poder [acción]»**. Decide qué debe aparecer primero y dónde debe estar la acción. Adapta la composición al contenido y a la tarea manteniendo los patrones establecidos de cabeceras, navegación, formularios, tablas y acciones. Compón con el HTML y los tokens disponibles; los estilos específicos pertenecen a la aplicación.

- **Pantalla de trabajo:** da prioridad a aquello que se consulta o modifica: una cola, tabla, agenda o formulario. Si la tarea es desbloquear pedidos, muestra qué los retiene y qué se puede hacer por cada uno. Usa cifras de resumen solo si ayudan a decidir; un saludo y tres indicadores no son un punto de partida obligatorio.
- **Página pública:** muestra lo que el visitante viene a consultar o usar, y pon la acción en su contexto. Para reservar una clase, el horario y las plazas disponibles pueden llevar la página. Para descargar una herramienta, un ejemplo de su salida puede explicar más que tres bloques de ventajas.

Si hay dos flujos plausibles, compara qué decisión facilita cada composición. Una cola por hora ayuda a quien resuelve todos los pedidos; agrupar por causa ayuda si distintos equipos se los reparten. Consulta «Cola o grupos para pedidos retenidos» en `references/RECIPES.md`.

**Primer pantallazo:** abre la pantalla al ancho móvil objetivo, sin desplazarla. Comprueba si se ve el primer dato que permite decidir y dónde actuar: el bloqueo y el enlace del primer pedido, el primer ajuste editable o el horario y el itinerario de una visita. Si quedan debajo de una cabecera decorativa, acorta la cabecera. Con zoom o texto ampliado, conserva el orden y deja que se desplace el contenido; no fuerces que quepa recortándolo.

**Datos y errores:** para una región que consulta datos, diseña a la vez la
carga, el vacío, el error recuperable y el resultado. Si hay filtros, distingue
entre «no hay registros» y «no coinciden los filtros»: cada caso tiene una
salida diferente. Si el proyecto no tiene un patrón para estos estados, toma
la [cola de pedidos](references/RECIPES.md#cola-de-pedidos-cuatro-estados)
como punto de partida y reutiliza los componentes del proyecto.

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
3. **Si vas a editar, anota primero lo que debe seguir funcionando.** Conserva destinos, datos, formularios (incluidos su método, nombres y estados), acciones, selectores usados por scripts y pruebas, y recorrido del foco. Un dato informativo no se convierte en un control editable para rellenar la interfaz: comprueba que la aplicación admite el cambio. Usa los tokens y patrones del proyecto antes de añadir estilos propios. Si el encargo consiste en reorganizar los controles o el contenido, conserva el fondo, el borde y el espaciado interior del bloque salvo que también quieras cambiar su aspecto.
4. **Compara el antes y el después.** Comprueba en ambos tamaños que la tarea es más clara y que los recorridos afectados siguen funcionando. Revisa la página en su contexto, incluida la cabecera al desplazarte si es fija. Ejecuta las pruebas disponibles y el validador para el HTML resultante cuando corresponda. Indica qué se verificó en navegador.

## Rediseña la interfaz

En OpenCode basta con uno de estos encargos breves:

| Encargo | Qué cambia |
|---|---|
| `@dctcss Rediseña todo con el estilo predeterminado` | Adopta la paleta, tipografía, espaciado, densidad y superficies predeterminados de la versión instalada de dctcss. Conserva el nombre y el logotipo. Revisa las sobreescrituras visuales que impidan aplicar esos valores. |
| `@dctcss Rediseña todo conservando la marca` | Recompón las páginas con layouts y componentes de dctcss, conservando el logotipo, la paleta, la tipografía y los demás rasgos de la identidad existente. Adapta los tokens en el CSS de la aplicación cuando haga falta. |

Estos encargos piden implementar el rediseño. «Todo» abarca las páginas y los
componentes compartidos; si el encargo nombra páginas concretas, limita el alcance a ellas.

1. Antes de editar, inventaría rutas, plantillas compartidas y estados de la UI. Registra enlaces, formularios (destino, método y campos), acciones y selectores que usan los scripts y las pruebas. Conserva su funcionamiento, el contenido y la lógica de negocio.
2. Empieza por la navegación, el layout base y los componentes compartidos. Después revisa cada página según «Diseña desde la tarea»: recompón la jerarquía y el marcado para que el contenido y la acción principal respondan a la tarea de esa página. Conserva los estilos propios necesarios en el CSS de la aplicación.
3. Compara los recorridos y estados antes y después en móvil y escritorio. Comprueba el teclado y el foco, ejecuta las pruebas disponibles y valida el marcado. Si la aplicación genera HTML en el cliente, valida el DOM renderizado y vuelve a comprobarlo tras las interacciones relevantes. Indica qué rutas y estados verificaste y cuáles quedaron sin comprobar.

## Matriz de decisión

| Necesidad | Elección |
|---|---|
| Acción | `button.dct-button` |
| Navegación | Enlace con `href`, opcionalmente `a.dct-button` |
| Destino temporalmente no disponible | Texto con el estado visible; muestra el enlace cuando esté disponible |
| Flujo vertical | `.dct-stack` |
| Fila que envuelve | `.dct-cluster` |
| Columnas autoajustables | `.dct-grid` |
| Contenido independiente | `article.dct-card` |
| Pares de etiqueta y valor en una ficha | `dl.dct-detail-list` |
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
| Indicador con cifra | `.dct-card.dct-is-stat` con `.dct-card-value` dentro del cuerpo. Para navegar, `a.dct-card` con `href` y sin controles anidados. |
| Estado breve | `.dct-badge.dct-is-dotted` con texto explícito |
| Selección resaltada | `label.dct-choice.dct-is-chip` con checkbox o radio nativo |
| Filtros | `.dct-filter-bar`, `.dct-filter-actions` y `.dct-filter-full` para grupos de fila completa |
| Distribución de categorías | `.dct-progress-stacked` con `.dct-progress-segment` y leyenda visible; para avance individual, `progress` |
| Acciones en tabla | `.dct-is-actions` en `th` y `td`, botones `.dct-is-small`; `aria-pressed` en botones conmutables de nombre estable |
| Paginación de resultados | `.dct-pagination-summary`, lista con `.dct-pagination-label` junto a flechas y formulario `.dct-pagination-jump` |
| Menú lateral persistente | `.dct-sidebar.dct-is-sticky` desde 64rem; comprueba el foco al desplazar |

## Paneles administrativos

Consulta el [panel de administración](references/RECIPES.md#panel-de-administración) y la [selección múltiple](references/RECIPES.md#selección-múltiple-con-buscador). Mantén los filtros al paginar. La aplicación calcula intervalos, responde a las búsquedas y actualiza `aria-pressed`. Usa `details` dentro de una celda para ampliar información de fila.

Antes de crear CSS, revisa componente, modificadores, receta, utilidades y tokens. Para campos usa `.dct-field-group`; para columnas automáticas ajusta `--dct-grid-min`. Usa `.dct-col-full` en Grid, `.dct-items-end`, `.dct-justify-center` y `.dct-justify-end` para alinear. Prueba `.dct-min-w-0` y `.dct-break-anywhere` con identificadores largos, `.dct-tabular-nums` para cifras sin cambiar la alineación, `.dct-overflow-x-auto` o `.dct-overflow-y-auto` en regiones acotadas.

## Inclusión y nombres

Incluye una sola variante:

```html
<link rel="stylesheet" href="/ruta/a/dct.min.css">
```

Usa `dct.css` para depuración. Carga las personalizaciones después y nunca edites artefactos generados.

Toda API propia lleva `dct-`: clases `.dct-*`, tokens `--dct-*`, atributos `data-dct-theme` y `data-dct-density`, y animación `dct-spin`. No atribuyas al framework clases genéricas ni nombres fuera del inventario.

## Recetas autoritativas

Las clases `app-*`, el CSS y los scripts de `references/RECIPES.md` pertenecen a la aplicación. Si el proyecto no tiene un patrón equivalente, toma esas composiciones como punto de partida para toolbar, encabezado de página, KPI, panel, lista de actividad y empty state: no existen `.dct-toolbar`, `.dct-page-header`, `.dct-kpi`, `.dct-panel`, `.dct-activity-list` ni `.dct-empty-state`.

Tampoco existe `.dct-dropdown`: consulta el contrato de popover en la referencia de componentes.

Para detectar actualizaciones, compara la versión instalada con el campo `version` de `/release.json`. Revisa después `references/CHANGELOG.md` o `/changelog.html` y ejecuta las pruebas de la aplicación antes de sustituir el CSS. Las URLs `/downloads/*` son `latest`: no actualices automáticamente producción ni las trates como artefactos históricos inmutables.

## Nombres de API por tema

Consulta las referencias de arriba para ver qué elementos y combinaciones admite cada nombre.

- **Layout:** `.dct-container`, `.dct-stack`, `.dct-cluster`, `.dct-grid`, `.dct-sidebar-layout`,
  `.dct-sidebar`, `.dct-main`.
- **Componentes:** `.dct-button`, `.dct-icon`, `.dct-display`, `.dct-title`, `.dct-subtitle`, `.dct-meta`,
  `.dct-message`, `.dct-message-icon`, `.dct-message-body`, `.dct-message-title`, `.dct-message-content`,
  `.dct-message-actions`, `.dct-card`, `.dct-card-media`, `.dct-card-body`, `.dct-card-title`,
  `.dct-card-subtitle`, `.dct-card-content`, `.dct-card-actions`, `.dct-detail-list`, `.dct-detail-pair`,
  `.dct-table-wrap`, `.dct-table`, `.dct-table-caption`, `.dct-content`, `.dct-badge`, `.dct-progress`,
  `.dct-card-value`, `.dct-progress-stacked`, `.dct-progress-segment`,
  `.dct-avatar`, `.dct-dialog`, `.dct-dialog-header`, `.dct-dialog-title`, `.dct-dialog-body`,
  `.dct-dialog-actions`, `.dct-accordion`, `.dct-disclosure`, `.dct-disclosure-summary`,
  `.dct-disclosure-content`, `.dct-popover`.
- **Formularios:** `.dct-field`, `.dct-field-group`, `.dct-fieldset`, `.dct-legend`, `.dct-label`,
  `.dct-filter-bar`, `.dct-filter-actions`, `.dct-filter-full`,
  `.dct-help`, `.dct-input`, `.dct-textarea`, `.dct-select`, `.dct-choice`, `.dct-input-group`,
  `.dct-input-addon`, `.dct-switch`, `.dct-file`.
- **Navegación:** `.dct-breadcrumb`, `.dct-breadcrumb-list`, `.dct-breadcrumb-item`, `.dct-tabs`,
  `.dct-tabs-list`, `.dct-tab`, `.dct-pagination`, `.dct-pagination-list`, `.dct-pagination-link`,
  `.dct-pagination-summary`, `.dct-pagination-jump`, `.dct-pagination-label`,
  `.dct-skip-link`, `.dct-navbar`, `.dct-navbar-brand`, `.dct-navbar-toggle`, `.dct-navbar-menu`,
  `.dct-navbar-item`, `.dct-navbar-actions`, `.dct-menu`, `.dct-menu-list`, `.dct-menu-item`.
- **Utilidades:** `.dct-block`, `.dct-inline`, `.dct-flex`, `.dct-inline-flex`, `.dct-hidden`,
  `.dct-min-w-0`, `.dct-break-anywhere`, `.dct-tabular-nums`, `.dct-items-end`, `.dct-justify-end`,
  `.dct-justify-center`, `.dct-overflow-x-auto`, `.dct-overflow-y-auto`, `.dct-col-full`,
  `.dct-text-start`, `.dct-text-center`, `.dct-text-end`, `.dct-text-muted`, `.dct-gap-1`, `.dct-gap-2`,
  `.dct-gap-3`, `.dct-gap-4`, `.dct-gap-5`, `.dct-gap-6`, `.dct-sm-block`, `.dct-sm-inline`, `.dct-sm-flex`,
  `.dct-sm-inline-flex`, `.dct-sm-hidden`, `.dct-md-block`, `.dct-md-inline`, `.dct-md-flex`,
  `.dct-md-inline-flex`, `.dct-md-hidden`, `.dct-lg-block`, `.dct-lg-inline`, `.dct-lg-flex`,
  `.dct-lg-inline-flex`, `.dct-lg-hidden`, `.dct-p-0`, `.dct-p-1`, `.dct-p-2`, `.dct-p-3`, `.dct-p-4`,
  `.dct-p-5`, `.dct-p-6`, `.dct-mb-0`, `.dct-mb-1`, `.dct-mb-2`, `.dct-mb-3`, `.dct-mb-4`, `.dct-mb-5`,
  `.dct-mb-6`, `.dct-items-center`, `.dct-justify-between`, `.dct-wrap`, `.dct-grow`, `.dct-w-full`,
  `.dct-max-w-full`, `.dct-overflow-auto`, `.dct-overflow-hidden`, `.dct-sr-only`.
- **Modificadores:** `.dct-is-primary`, `.dct-is-secondary`, `.dct-is-danger`, `.dct-is-info`,
  `.dct-is-stat`, `.dct-is-chip`, `.dct-is-sticky`, `.dct-is-dotted`, `.dct-is-actions`,
  `.dct-is-warning`, `.dct-is-elevated`, `.dct-is-hover-elevated`, `.dct-is-inverse`, `.dct-is-small`,
  `.dct-is-medium`, `.dct-is-large`, `.dct-is-fullwidth`, `.dct-is-fullwidth-mobile`, `.dct-is-icon-only`,
  `.dct-is-loading`, `.dct-is-error`, `.dct-is-success`, `.dct-is-striped`, `.dct-is-hoverable`,
  `.dct-is-compact`, `.dct-is-numeric`, `.dct-is-selected`.
- **Atributos:** `data-dct-theme`, `data-dct-density`, `type`, `disabled`, `readonly`, `required`, `hidden`,
  `open`, `href`, `id`, `for`, `alt`, `tabindex`, `aria-label`, `aria-labelledby`, `aria-describedby`,
  `aria-hidden`, `aria-disabled`, `aria-busy`, `aria-invalid`, `aria-current`, `aria-expanded`,
  `aria-controls`, `aria-pressed`, `aria-sort`, `role`, `scope`, `method`, `popover`, `popovertarget`, `max`, `value`.

## Checklist obligatorio de salida

Antes de devolver código, comprueba:

- Revisa CSS propio, media queries y scripts: elimina duplicados de componentes, tokens, Grid, Cluster y controles nativos. Conserva la identidad y las dimensiones específicas del producto.
- Toda clase, modificador, token y atributo `data-dct-*` aparece en `references/dctcss-api.json`.
- Cada parte tiene sus clases base, ancestros e hijos requeridos.
- Las acciones usan `button`; la navegación usa enlaces con `href` real.
- Existen labels, captions, legends, nombres accesibles y relaciones ARIA cuando corresponden.
- Los estados no dependen solo del color.
- Prueba las recetas con el CSS distribuido sin estilos privados de la galería. Comprueba `hidden` al cambiar de ancho, las leyendas con texto ampliado y los botones conmutables de icono con colores forzados.
- `disabled`, `readonly`, `required`, `open` y otros estados nativos no se sustituyen por clases visuales.
- El contenido tolera móvil, zoom y texto largo. Comprueba contraste en ambos temas, teclado, foco visible y movimiento reducido.
- Compara la pantalla con una vista equivalente del proyecto en móvil y escritorio. Comprueba que los elementos con la misma función mantienen la misma jerarquía, apariencia y comportamiento, teniendo en cuenta las diferencias visuales pedidas expresamente. Si no existe una vista equivalente o no puedes revisarla, indica qué quedó sin comprobar.
- Recorre con Tab también los elementos detrás de barras fijas o dentro de regiones con desplazamiento. Comprueba que se ven el foco y el texto, y que el foco contrasta con la superficie real de tarjetas, paneles y elementos emergentes.
- Si se ha diseñado una pantalla nueva, la tarea se reconoce en los títulos, el contenido que destaca y la acción disponible; la pantalla supera el test del intercambio.
- Si se pudo revisar una pantalla nueva en móvil, el primer dato útil y la acción o su entrada tienen prioridad sobre la cabecera decorativa.
- La aplicación implementa los comportamientos que CSS no puede mantener.
- El validador de contratos termina sin errores cuando está disponible. Comprueba por separado la validez del HTML, la accesibilidad y el comportamiento en navegador.
- Solo se enlaza una variante CSS.
