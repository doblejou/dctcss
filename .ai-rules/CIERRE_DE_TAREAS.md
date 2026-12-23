---
title: "Cierre de tareas"
description: "Requisitos del informe de cierre de tareas en proyectos web."
lang: "es"
version: 1
---

# Cierre de tareas

## Ámbito

Aplica estas reglas a las tareas de proyectos web que seleccionen expresamente
este documento en su `APP.md` raíz. Respeta las particularidades y excepciones
declaradas en [APP.md](../APP.md), conforme a [AGENTS.md](../AGENTS.md).

## Informe de cierre obligatorio

Incluye un cierre breve en cada respuesta final, también en consultas y tareas
incompletas o bloqueadas. Incluye siempre **Resultado**. Añade los demás
apartados solo si tienen información que registrar.

- **Resultado:** resume qué has completado y qué queda pendiente.
- **Flujo de ejecución:** registra en orden de inicio las herramientas, los
  comandos y los scripts usados. Usa una línea por paso con su nombre o ruta,
  resultado breve y duración. Agrupa las llamadas rutinarias consecutivas o en
  paralelo por finalidad (p. ej., «3 lecturas de configuración (`read`)»).
  Si ejecutas un archivo `.sh`, cita su ruta y registra el resultado y la
  duración del script completo. No enumeres sus comandos internos; detalla
  solo los comandos ejecutados directamente fuera del script.
  Registra aparte los fallos que afectaron al resultado. Incluye los argumentos
  solo si son necesarios para entender el paso. Detalla cada llamada si el
  usuario o `APP.md` lo pide.
- **Documentos y skills:** indica en una línea las rutas de los documentos
  `.md` y los nombres de los skills usados. Marca los reutilizados del contexto.
- **Ficheros afectados:** enumera los archivos creados, modificados o eliminados
  y resume los cambios sin repetir el resultado.
- **Validaciones y limitaciones:** indica qué quedó verificado, qué comprobación
  queda pendiente y qué herramientas cuya ausencia comprobaste limitaron el
  trabajo. Si el resultado de una comprobación ya consta en el flujo, remite a
  ese paso.

## Reglas del registro

- Usa las duraciones medidas que ya tengas (`ms`, `s` o `min`). Si no hay
  medición, escribe `No medido`. Para un grupo o para el flujo completo, usa
  el tiempo transcurrido del inicio al fin; no sumes tiempos solapados ni
  hagas llamadas adicionales solo para rellenar el informe.
- Omite o enmascara secretos, credenciales y argumentos sensibles.
- Guarda el informe en un archivo solo si una instrucción explícita o una regla
  del proyecto lo exige.
