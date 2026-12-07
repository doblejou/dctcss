# Instrucciones de desarrollo

Este proyecto utiliza OpenCode. Este fichero es el punto de entrada de sus reglas
específicas, que complementan las instrucciones de OpenCode.

## Lectura y aplicación

Leer el `APP.md` raíz y los documentos enumerados en su sección «Documentos
aplicables». Las rutas son relativas a la raíz del proyecto.

Aplicar las particularidades y excepciones de `APP.md`, y cada documento
seleccionado únicamente dentro de su ámbito. Un proyecto puede combinar varios
ámbitos, como webapp y Bash.

La presencia de un documento en `.ai-rules/` no lo activa: debe estar seleccionado
en `APP.md`. Si falta `APP.md` o un documento seleccionado, señalar la referencia
ausente y no inferir su contenido.

## Precedencia

- Respetar siempre las instrucciones de mayor prioridad de OpenCode.
- Ante un conflicto entre `APP.md` y una regla compartida, prevalece `APP.md`.
- Las reglas compartidas no sobrescritas siguen vigentes.
- El orden de los documentos seleccionados no establece prioridad.
- Si dos documentos compartidos presentan un conflicto que `APP.md` no resuelve,
  solicitar aclaración para resolverlo en `APP.md`.

## Comunicación durante la tarea

Da actualizaciones breves a medida que avanzas: cuenta qué estás revisando,
modificando o ejecutando y con qué propósito. Menciona los comandos
relevantes y resume sus resultados cuando ayuden a entender el siguiente paso.
En tareas largas, informa del progreso entre etapas sin esperar al resumen
final. Agrupa las lecturas, búsquedas y demás operaciones rutinarias.

## Herramientas auxiliares

Si necesitas una herramienta auxiliar, comprueba primero si ya está instalada.
Si falta, búscala con el gestor de paquetes del entorno. Si la encuentras, pide
al propietario del proyecto que la instale e indica el nombre del paquete y para
qué lo necesitas. Si no la encuentras o el entorno no tiene gestor de paquetes,
consulta con el propietario antes de recurrir a otra fuente.

## Personalización

No modificar `.ai-rules/` ni este fichero para adaptar las reglas al proyecto.
Registrar la selección, las particularidades y las excepciones en el `APP.md`
raíz. Las actualizaciones de los documentos compartidos proceden de su repositorio
de origen.
