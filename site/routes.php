<?php

declare(strict_types=1);

const SITE_MOVED_PAGES = [
    'fundamentals' => ['title' => 'Empezar con IA', 'page' => 'empezar-con-ia'],
    'recipes' => ['title' => 'Ejemplos de interfaz', 'page' => 'ejemplos'],
    'components' => ['title' => 'Componentes', 'page' => 'ejemplos', 'anchor' => 'componentes'],
    'forms' => ['title' => 'Formularios', 'page' => 'ejemplos', 'anchor' => 'formularios'],
    'application' => ['title' => 'Aplicación de referencia', 'page' => 'ejemplos', 'anchor' => 'aplicacion-demo'],
    'layout' => ['title' => 'Distribución de página', 'page' => 'ejemplos', 'anchor' => 'distribucion'],
    'navigation' => ['title' => 'Navegación', 'page' => 'ejemplos', 'anchor' => 'navegacion'],
    'utilities' => ['title' => 'Utilidades', 'page' => 'ejemplos', 'anchor' => 'utilidades'],
];

################################################
#
#  moved_page_href
#
#  Devuelve el enlace estático a la página o al apartado que sustituye una ruta.
#
################################################
function moved_page_href(array $destination): string
{
    return $destination['page'] . '.html' . (isset($destination['anchor']) ? '#' . $destination['anchor'] : '');
}
