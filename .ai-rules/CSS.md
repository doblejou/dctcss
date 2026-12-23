---
title: "CSS"
description: "Criterios para hojas de estilo CSS y para mantener la coherencia visual de las interfaces."
lang: "es"
version: 2
---

# CSS

## Ámbito

Hojas de estilo CSS y coherencia visual de las interfaces de los proyectos que
seleccionen este documento en su `APP.md` raíz. Las particularidades y
excepciones del proyecto se declaran en [APP.md](../APP.md), conforme a
[AGENTS.md](../AGENTS.md).

## Framework y skill

Utilizar `dctcss` como framework CSS por defecto, salvo que `APP.md` indique otra
opción o establezca que no se utilice un framework.

Cuando el proyecto utilice `dctcss`, su skill debe estar disponible. Cargarlo y
consultarlo antes de trabajar con el framework. Si no está disponible, avisar al
usuario y no inferir sus convenciones ni su API.

Reutilizar las clases, componentes y variables de `dctcss` antes de crear estilos
equivalentes. Mantener los estilos propios separados del framework; no modificar
sus archivos para personalizar la aplicación.

## Coherencia entre pantallas

Mantener por defecto un sistema visual coherente en toda la web, incluidas las
páginas públicas y las áreas privadas. Aplicar las excepciones visuales
duraderas registradas en `APP.md`. Si el encargo pide expresamente una excepción
puntual, limitarla al alcance del encargo. Registrar en `APP.md` las excepciones
que cambien una convención del proyecto o deban aplicarse en futuras tareas.

- Antes de crear o modificar una pantalla, localizar las referencias indicadas
  en `APP.md`. Si no las indica, buscar los estilos y componentes compartidos o
  las vistas que ya establecen el patrón en el proyecto.
- Reutilizar la tipografía, la paleta y la escala de espaciado del proyecto, así
  como sus patrones de navegación, cabeceras, formularios, botones, tablas y
  mensajes de estado. Los elementos con la misma función deben conservar su
  jerarquía visual y comportamiento. La composición de cada página puede
  adaptarse a su contenido y a la tarea manteniendo esas convenciones.
- Si no hay un patrón establecido y su uso va a repetirse, definirlo en una
  plantilla o componente compartido. Si ya hay variantes incompatibles y
  ninguna es la referencia, señalar la discrepancia y proponer cuál adoptar.
- Comprobar la vista afectada junto a las referencias pertinentes en los anchos
  admitidos. Comparar los elementos y estados equivalentes, como carga, vacío
  y error, cuando correspondan.

## Criterios de implementación

Antes de escribir JavaScript preguntarse siempre:

> ¿Puede resolverse únicamente con HTML5 o CSS?

Preferir CSS cuando la solución sea:

- más simple;
- accesible;
- mantenible.

Aprovechar CSS moderno siempre que simplifique el código y sea compatible con
los navegadores definidos en `APP.md`.

## Organización y cascada

- Organizar los estilos por responsabilidades y componentes, sin imponer un
  archivo por componente si no mejora su mantenimiento.
- Centralizar valores compartidos mediante propiedades personalizadas, reutilizando
  las variables existentes antes de definir otras equivalentes.
- Mantener selectores claros y una especificidad baja y predecible. Evitar
  selectores excesivamente largos o dependientes de anidaciones profundas del HTML.
- Evitar `!important` salvo una necesidad concreta que no pueda resolverse de
  forma sencilla mediante la cascada o las opciones del framework.

## Formato

- Utilizar Allman Style: colocar las llaves de apertura y cierre de bloques en
  líneas separadas.
- Dejar una línea en blanco después de cada cierre `}` antes del siguiente código,
  incluido el cierre de un bloque exterior.

## Distribución

En proyectos sin un proceso de build autorizado, mantener CSS servible como
archivos estáticos.
