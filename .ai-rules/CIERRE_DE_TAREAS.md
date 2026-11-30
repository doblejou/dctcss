# Cierre de tareas

## Ámbito

Aplica estas reglas a las tareas de proyectos web que seleccionen expresamente
este documento en su `APP.md` raíz. Respeta las particularidades y excepciones
declaradas en [APP.md](../APP.md), conforme a [AGENTS.md](../AGENTS.md).

## Informe de cierre obligatorio

Incluye el informe en la respuesta final de cada tarea, también si es una
consulta, una revisión sin cambios o una tarea incompleta o bloqueada. Incluye
todos los apartados siguientes con los nombres y el orden indicados. Si un
apartado no tiene entradas, escribe `Sin entradas`, salvo donde se indique
otro texto.

- **Resultado:** resume qué has completado y qué queda pendiente.
- **Flujo de ejecución:** registra los pasos en orden de inicio e identifica
  los que se ejecutaron en paralelo. Incluye cada llamada a una herramienta,
  comando y ejecución de un script, aunque haya fallado. Identifica la
  herramienta por su nombre, el comando tal como se ejecutó o el script por
  su ruta o nombre. Incluye los argumentos relevantes, el resultado y el
  tiempo transcurrido de cada ejecución. Si una llamada ejecutó un comando
  o script, regístralo como subpaso con su propio resultado y duración. Añade
  las demás acciones que contribuyeron al resultado.
- **Documentos `.md` consultados:** enumera las rutas de los documentos que
  usaste. Indica si los leíste durante la tarea o si los reutilizaste desde
  el contexto.
- **Skills utilizados:** enumera los skills que consultaste durante la tarea o
  cuyas instrucciones reutilizaste desde el contexto. Distingue ambos casos.
- **Ficheros afectados:** enumera los archivos creados, modificados o eliminados
  y resume el cambio en cada uno.
- **Herramientas de sistema no encontradas:** incluye solo las herramientas
  cuya ausencia hayas comprobado. Indica cómo lo comprobaste y qué tareas o
  validaciones se vieron afectadas. Si encontraste la herramienta pero falló
  al ejecutarla o no pudiste ejecutarla, anótalo en el flujo. Si no comprobaste
  la disponibilidad de ninguna, escribe `Disponibilidad no comprobada`.
- **Validaciones:** resume qué quedó verificado y con qué limitaciones.
  Remite al paso correspondiente del flujo si ya consta allí el resultado.
  Indica las comprobaciones pendientes que afecten a la confianza en el
  resultado.

## Reglas del registro

- Separa las propuestas de las acciones realizadas.
- Expresa las duraciones medidas en `ms`, `s` o `min`. Usa el dato de la
  herramienta o una medición directa. Escribe `No medido` si no dispones de
  ese dato. Si incluyes un total, mídelo del inicio al fin del flujo.
- Omite o enmascara secretos, credenciales y argumentos sensibles.
- Guarda el informe también en un archivo solo si lo exige una instrucción
  explícita o una regla documentada del proyecto.

Antes de responder, revisa el informe con estas reglas y corrige las omisiones.
