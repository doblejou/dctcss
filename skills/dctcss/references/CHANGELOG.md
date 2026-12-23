# Changelog

Todos los cambios relevantes de dctcss se documentan en este archivo.

## 1.8.0 - 2026-12-24

- Los componentes respetan `hidden` al cambiar de ancho. Las leyendas se reajustan en WebKit y los botones pulsados muestran un borde interior en modo de colores forzados.
- El validador comprueba `aria-pressed` en botones y rechaza controles o descendientes con `tabindex` dentro de tarjetas enlazadas.
- Filter Bar organiza campos y acciones. Progress Stacked representa distribuciones con una leyenda textual.
- Card admite enlaces, valores y colores semánticos. Badge incorpora un punto opcional y Choice resalta las opciones marcadas. Button refleja `aria-pressed`.
- Table incorpora celdas de acciones, Pagination admite intervalo y salto directo y Sidebar puede mantenerse visible en escritorio.
- Nueve utilidades de tamaño, texto, alineación, cuadrícula y desplazamiento. La skill, las recetas, el validador y la galería incluyen los nuevos contratos. Los mínimos de navegador se mantienen.

## 1.7.7 - 2026-12-11

- La skill mantiene por defecto la coherencia visual entre páginas públicas y áreas privadas: consulta las referencias del proyecto, reutiliza sus estilos y componentes compartidos y parte de las recetas de dctcss cuando falta un patrón equivalente.
- El checklist compara vistas equivalentes en móvil y escritorio para comprobar la jerarquía, la apariencia y el comportamiento. La API CSS y los mínimos de navegador se mantienen.

## 1.7.6 - 2026-12-10

- Los formularios acercan etiquetas y ayudas a su control; las etiquetas pasan a seminegrita y las leyendas conservan el énfasis. Error y éxito se muestran con borde de color y mensaje, sin teñir el fondo del campo.
- El formulario de contacto y su respuesta de error comparten composición. La receta incluye una acción secundaria de fondo suave con CSS de aplicación, y la mesa de expediciones concentra el estado retenido en una etiqueta.
- Se conservan las clases, los tokens y los mínimos de navegador.

## 1.7.5 - 2026-12-09

- El titular destacado crece en pantallas amplias y los títulos equilibran sus líneas cuando el navegador lo admite. Se conservan las clases, los tokens y los mínimos de navegador.
- La mesa de expediciones da prioridad a la cola y agrupa la ficha y el informe con espacio, sin añadir CSS al framework para esa composición.
- Eliminadas las declaraciones de los tokens de navegación inversa que los temas ya definían en la raíz.

## 1.7.4 - 2026-12-09

- La skill añade dos encargos breves para rediseñar una interfaz existente: adoptar la apariencia predeterminada de dctcss o conservar la identidad visual del proyecto.
- El flujo de rediseño cubre páginas, componentes compartidos y comprobación de los recorridos existentes. La API CSS y los mínimos de navegador se mantienen.

## 1.7.3 - 2026-12-09

- `scripts/release.sh` automatiza la preparación y la publicación de releases en dos pasos: deja los cambios listos para revisión, permite reanudar tras el push y comprueba los adjuntos publicados.
- El README documenta el flujo. La API CSS y los mínimos de navegador se mantienen.

## 1.7.2 - 2026-12-09

- La cabecera de la documentación deja visibles los destinos del índice al ampliar el texto.
- El validador rechaza referencias vacías usadas como nombre accesible o descripción de un error.
- Las URLs del CSS dependen de su contenido, y el build regenera la skill si faltan sus referencias.
- La API CSS y los mínimos de navegador se mantienen.

## 1.7.1 - 2026-12-08

- Los ejemplos de ajustes y pedidos conservan una superficie coherente; la cabecera de la web es opaca al desplazarse.
- La skill concreta qué estilos preservar al reorganizar contenido y pide revisar el resultado dentro de la página.
- Las pruebas visuales cubren ambas comparaciones y la cabecera desplazada. La API CSS y los mínimos de navegador se mantienen.

## 1.7.0 - 2026-12-08

- Añadidas `.dct-detail-list` y `.dct-detail-pair` para mostrar etiquetas encima de sus valores en una fila adaptable. El componente mantiene cada par unido, permite partir textos largos y usa los temas y la densidad del framework.
- La receta «Lista compacta de pares», el manifiesto, la skill y la galería documentan el componente. Los mínimos de navegador se mantienen.
- La galería abre con una mesa de expediciones: se puede recorrer la cola, consultar la ficha de un pedido retenido y simular el cierre del turno.
- La skill incorpora un índice por tarea y lleva los contratos de marcado a referencias temáticas.

## 1.6.9 - 2026-12-08

- La skill y las recetas muestran los estados de una cola, cómo recuperar un formulario rechazado y cómo mantener visible la identidad de fila en tablas móviles.
- El kit de desarrollo añade un inventario antes/después, validación de rutas renderizadas y encargos reproducibles para evaluar la skill.
- La auditoría comprueba solapamientos, foco, contraste y casos responsive con RTL o texto ampliado.
- La web reorganiza la galería y la guía de IA alrededor de los casos prácticos. Sin cambios en la API CSS ni en los mínimos de navegador.

## 1.6.8 - 2026-12-08

- Corregida la receta de confirmación con diálogo: cancelar con Escape tras reabrirlo ya no reutiliza la confirmación anterior.
- Simplificada la skill: el manifiesto centraliza el inventario de API y las recetas comparten un único ejemplo de navegación responsive.
- Ampliada la guía de diseño y pulido con una ficha visual reutilizable, criterios para priorizar el primer pantallazo móvil y comparativas de pedidos y ajustes en la galería.
- Los ejemplos de la documentación y el validador distribuible usan las mismas reglas de contratos HTML. Sin cambios en la API CSS ni en los mínimos de navegador.

## 1.6.7 - 2026-12-07

- La skill orienta el diseño de pantallas nuevas desde la tarea principal y ayuda a conservar la jerarquía y los flujos de las pantallas existentes.
- La skill añade un flujo para revisar y pulir pantallas: priorizar hallazgos, preservar los recorridos y comparar el resultado en móvil y escritorio.
- Ajustado el marcado de los indicadores y del aviso en la receta de dashboard para que la jerarquía de encabezados refleje la estructura de la pantalla.
- La portada demuestra el proceso con una cola de pedidos y la guía de IA incluye el encargo para reproducirla.
- Sin cambios en la API CSS ni en los mínimos de navegador.

## 1.6.6 - 2026-11-26

- Rediseñadas la portada y la documentación con una demostración de componentes, un índice adaptable y un favicon SVG local.
- Añadida una guía para integrar CSS y skill con OpenCode, Codex, Claude Code y otros agentes compatibles. La API CSS no cambia.
- El validador PHP deja de servirse desde `/downloads/`. Sigue incluido en la distribución y `release.json` indica el adjunto de la versión correspondiente en GitHub.

## 1.6.5 - 2026-11-26

- La web enlaza al código fuente y a las releases de GitHub. Las descargas actuales siguen en el sitio oficial y el mismo build estático sirve para desarrollo y producción.
- Añadidos scripts para preparar las reglas compartidas como ficheros normales y desplegar desde la rama remota. El despliegue valida la configuración y la release antes de activar `public/`.

## 1.6.4 - 2026-11-26

- Añadidas dos recetas optativas: resumen adaptable al ancho del contenedor y acordeones exclusivos por grupo con `details[name]`. La web y la skill muestran cómo usarlas sin JavaScript.
- Documentados los motores probados, los mínimos declarados y la degradación prevista. Las pruebas verifican ambas recetas con teclado y el layout con texto al 200%. No cambia la API CSS ni suben los mínimos de navegador.

## 1.6.3 - 2026-11-26

- Los validadores de HTML y snippets rechazan nombres ARIA requeridos en blanco y elementos sin capacidad nativa de botón usados como único disparador de un popover.
- El build serializa las publicaciones sobre el mismo destino y conserva los permisos de los artefactos con una máscara de creación restrictiva. Las pruebas de tablas usan un directorio temporal por ejecución.

## 1.6.2 - 2026-10-09

- Protegidos los badges breves con `white-space: nowrap`; las etiquetas largas requieren espacio o una solución de aplicación sin ocultar contenido.
- Los encabezados y las celdas `.dct-is-numeric` restablecen `overflow-wrap: normal` frente a reglas heredadas como `body { overflow-wrap: anywhere; }`, conservando los saltos entre palabras en contenido mixto.
- El wrapper de tabla puede contraerse dentro de Grid/Flex y mantiene el desplazamiento horizontal. La receta documenta importes indivisibles sin imponer nowrap a descripciones ni a toda la tabla.
- Añadidas comprobaciones de CSS legible/minificado en Chromium, Firefox y WebKit a 320/375 px, texto y zoom CSS al 200%, etiquetas largas y desplazamiento por teclado.

## 1.6.1 - 2026-09-30

- Refinado `.dct-is-hover-elevated` para subir visualmente el botón 1 px durante hover, además de mostrar la sombra, sin modificar dimensiones ni el layout.
- Conservado el efecto de pulsación; disabled y loading siguen excluidos. Con `prefers-reduced-motion: reduce` se omite la subida y se mantiene la sombra.
- Actualizados los ejemplos de la web, la skill y las pruebas de hover, retorno al reposo, active y movimiento reducido sin ampliar la API pública.

## 1.6.0 - 2026-09-30

- Añadido `.dct-is-hover-elevated` para botones y enlaces `.dct-button`: muestra una sombra `--dct-shadow-sm` únicamente durante hover en dispositivos que lo admiten, sin modificar el tamaño ni el layout.
- El efecto compone con las variantes y tamaños existentes, excluye disabled y loading, conserva el foco visible y respeta los temas y la reducción de movimiento mediante la transición del botón.
- Actualizados el manifiesto, la skill, la web y las comprobaciones contractuales y de navegador. Esta ampliación es compatible con el HTML válido de versiones 1.x anteriores y no eleva los mínimos de navegador.

## 1.5.5 - 2026-09-30

- Corregidos los botones `.dct-is-loading` dentro de `.dct-navbar.dct-is-inverse`: el texto permanece oculto visualmente y los spinners neutros y secundarios usan el color de contraste de la navbar, conservando los colores propios de primary y danger.
- Corregido el botón de copia de la documentación para recuperar su etiqueta original después de varias activaciones consecutivas.
- Añadidos un ejemplo canónico de acciones en carga y comprobaciones de regresión para la navbar inversa y la copia repetida, sin ampliar la API pública ni los mínimos de compatibilidad.

## 1.5.4 - 2026-08-03

- Corregido el estiramiento vertical de controles en `.dct-field-group` cuando campos adyacentes tienen cantidades distintas de contenido auxiliar, conservando la altura natural de inputs y selects con ayuda, errores y texto largo.

## 1.5.3 - 2026-07-29

- Corregida la alineación vertical de `.dct-message-icon` con la primera línea de mensajes sin título, conservando la separación entre `.dct-message-title` y `.dct-message-content` y la alineación superior en contenido multilínea.

## 1.5.2 - 2026-07-28

- Corregido el reset de `box-sizing` para conservar su aplicación en `::before` y `::after` tanto en el CSS legible como en el minificado, con validación distributiva y funcional de regresión.

## 1.5.1 - 2026-07-28

- Corregida la validación de producción para rechazar de forma determinista hosts con punto final y rangos IP locales, privados, reservados, documentales o especiales, manteniendo IPv4 e IPv6 públicas.
- Corregido el build sobre un `OUTPUT_ROOT` alternativo ya generado y añadida una prueba de reconstrucción idempotente.
- Alineados los validadores interno y distribuido: los snippets rechazan clases, atributos `data-dct-*` y valores desconocidos, mientras `.dct-help` solo requiere `aria-describedby` cuando la ayuda aporta instrucciones necesarias.
- Añadidas matrices shell específicas para configuración y contratos, un probe funcional del CSS minificado y targets directos de Make para ejecutar las comprobaciones.
- Corregida documentación derivada desactualizada sin cambiar la API CSS pública de 1.5.

## 1.5.0 - 2026-07-28

- Añadida `.dct-navbar.dct-is-inverse` con tokens propios y estados accesibles para marca, enlaces, elemento actual, botones, hover y foco en temas claro y oscuro.
- Ampliado `.dct-is-elevated` a `.dct-table-wrap` para presentar tablas como superficies elevadas sin perder su región desplazable y enfocable.
- Publicado `dctcss-validate.php`, un validador de contratos estáticos para archivos y directorios HTML consumibles desde CI o por agentes.
- Añadidas recetas canónicas de shell administrativo, panel de filtros y formulario móvil con acciones sticky, todas con responsabilidades de aplicación explícitas.
- Ampliadas las comprobaciones automáticas de texto largo, teclado, contraste, zoom al 200 % y 400 %, temas y reducción de movimiento.
- Esta actualización es aditiva y conserva el HTML válido de versiones 1.x anteriores.

## 1.4.0 - 2026-07-27

- Añadida una escala tipográfica pública con `.dct-display`, `.dct-title`, `.dct-subtitle` y `.dct-meta`, aplicada también al contenido editorial y a títulos de componentes.
- Publicados nuevos tokens de tipografía, lectura, superficies, bordes, estados semánticos, controles, paneles, navegación, movimiento y elevación para una personalización visual coordinada.
- Añadido el contexto heredable `data-dct-density="compact"` sin sustituir el modo cómodo predeterminado ni el modificador de tabla compacta existente.
- Añadido `.dct-is-icon-only` para botones cuadrados accesibles y un catálogo copiable de seis SVG inline basados en `currentColor`.
- Refinados temas claro, oscuro y automático, estados interactivos, controles nativos, sombras deliberadas y reducción global de movimiento no esencial.
- Publicadas seis recetas canónicas de aplicación y una pantalla completa de referencia construida únicamente con API pública dctcss en su interior.
- Esta actualización es aditiva: no elimina marcado válido de 1.2.0, pero cambia de forma visible los estilos predeterminados.

## 1.2.0 - 2026-07-27

- Añadido `/release.json` para que aplicaciones, agentes y procesos CI descubran la versión pública actual, su fecha, el changelog y las descargas `latest`.
- Publicado el historial en `/changelog.html` a partir de esta autoridad, sin mantener una segunda copia editable.
- Incluido `CHANGELOG.md` en la distribución, los checksums y las referencias autocontenidas de la skill.
- Documentado un flujo de actualización deliberado: comparar versiones, revisar cambios y probar la aplicación antes de sustituir el CSS.

## 1.1.0 - 2026-07-27

- Corregidos y protegidos mediante tests contractuales los selectores de controles descendientes en `.dct-field.dct-is-error` y de `.dct-is-numeric` aplicado directamente a `th` o `td`.
- Añadido `.dct-is-fullwidth-mobile` para botones a ancho completo por debajo de `40rem` y ancho automático desde ese breakpoint.
- Documentados los SVG de relleno y trazado con `currentColor` sin imponer globalmente `fill` ni `stroke`.
- Añadida una receta semántica de lista compacta basada en `dl` y CSS de aplicación, sin promoverla todavía a componente estable.
- Actualizados manifiesto, skill, web pública, artefactos distribuibles y checksums. Al adoptar 1.1.0 pueden retirarse los overrides temporales para los selectores corregidos y el ancho móvil de botones.

## 1.0.0 - 2026-07-24

Lanzamiento inicial de dctcss.

- Framework CSS moderno nativo, sin dependencias externas de ejecución y con API pública prefijada mediante `dct-`.
- Tokens, temas, layouts, componentes semánticos, formularios, navegación y utilidades responsive.
- Artefactos CSS legible y minificado, manifiesto `schemaVersion: 2`, recetas, licencia MIT completa y checksums SHA-256.
- Web pública responsive generada en `public/`, descargas CSS de la última release, documentación operativa para agentes y validaciones reproducibles.
- Configuración explícita mediante `DCTCSS_ENV=development|production` y `SITE_URL`, con `check-release` obligatorio para aplicar las reglas de producción.
- Contratos estructurales y de accesibilidad verificables para navbar, tablas, formularios, progress, loading, dialog y popover.

Esta es la primera publicación. No existen versiones públicas anteriores ni una ruta de migración.
