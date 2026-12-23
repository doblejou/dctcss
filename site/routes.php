<?php

declare(strict_types=1);

const GITHUB_REPOSITORY = 'https://github.com/doblejou/dctcss';

const SITE_PAGES = [
    'index' => 'Inicio',
    'empezar-con-ia' => 'Empezar con IA',
    'ejemplos' => 'Ejemplos',
    'changelog' => 'Cambios',
    'aviso-legal' => 'Aviso legal',
    'privacidad' => 'Política de privacidad',
];

const SITE_ASSETS = array
(
    'site.css',
    'recipes.css',
    'site.js',
    'favicon.svg',

);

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
#  canonical_url
#
#  Resuelve las rutas antiguas a su página canónica.
#
################################################
function canonical_url(string $siteUrl, string $slug): string
{
    $slug = SITE_MOVED_PAGES[$slug]['page'] ?? $slug;
    return $slug === 'index' ? $siteUrl . '/' : $siteUrl . '/' . $slug . '.html';
}

################################################
#
#  public_entries
#
#  Enumera las entradas permitidas en la raíz pública.
#
################################################
function public_entries(): array
{
    $entries = array
    (
        'assets',
        'downloads',
        'release.json',
        'robots.txt',
        'sitemap.xml',
        '.custom_apache_rules.conf',

    );
    foreach (SITE_PAGES + SITE_MOVED_PAGES as $slug => $page)
    {
        $entries[] = "$slug.html";
    }

    return $entries;
}

################################################
#
#  public_downloads
#
#  Limita las descargas locales a los dos CSS y al manifiesto.
#
################################################
function public_downloads(array $artifacts): array
{
    return array
    (
        $artifacts['css'],
        $artifacts['cssMinified'],
        $artifacts['api'],

    );
}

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
