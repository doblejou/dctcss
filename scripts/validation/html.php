<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/dctcss-validate.php';

function load_html(string $path): array
{
    $html = read_file($path);
    $previous = libxml_use_internal_errors(true);
    $document = new DOMDocument();
    $loaded = $document->loadHTML($html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    if (!$loaded) {
        fail("Cannot parse generated HTML: $path");
    }
    return [$document, $html];
}

function public_reference(
    string $reference,
    string $attribute,
    string $slug,
    string $path,
    string $publicDirectory,
    array $idsByPage,
): void {
    $reference = trim($reference);
    if ($reference === '' || preg_match('~^(?:[a-z][a-z0-9+.-]*:|//|/)~i', $reference) === 1) {
        fail("Empty, root-relative or remote $attribute in $path: $reference");
    }
    $urlPath = rawurldecode((string) parse_url($reference, PHP_URL_PATH));
    if ($urlPath === './')
    {
        $urlPath = 'index.html';
    }

    $fragment = rawurldecode((string) parse_url($reference, PHP_URL_FRAGMENT));
    $targetSlug = $slug;
    if ($urlPath !== '') {
        if (in_array('..', explode('/', str_replace('\\', '/', $urlPath)), true)) {
            fail("Escaping local reference in $path: $reference");
        }
        $targetPath = realpath($publicDirectory . DIRECTORY_SEPARATOR . $urlPath);
        $publicRoot = realpath($publicDirectory);
        if ($targetPath === false || $publicRoot === false || !is_file($targetPath) || !path_is_within($targetPath, $publicRoot)) {
            fail("Missing or escaping local reference in $path: $reference");
        }
        $targetSlug = pathinfo($targetPath, PATHINFO_EXTENSION) === 'html' ? basename($targetPath, '.html') : '';
    }
    if ($fragment !== '' && ($targetSlug === '' || !isset($idsByPage[$targetSlug][$fragment]))) {
        fail("Missing fragment target in $path: $reference");
    }
}

function element_class_names(DOMElement $element): array
{
    return preg_split('/\s+/', trim($element->getAttribute('class')), -1, PREG_SPLIT_NO_EMPTY) ?: [];
}

function validate_reference_application(DOMDocument $document, string $path): void
{
    $xpath = new DOMXPath($document);
    $root = $xpath->query('//*[@id="application-preview"]/*[1]')?->item(0);
    if (!$root instanceof DOMElement) {
        fail("Reference application lacks a distinct framework-only root in $path.");
    }
    foreach (array_merge([$root], iterator_to_array($root->getElementsByTagName('*'))) as $element) {
        if (!$element instanceof DOMElement) {
            continue;
        }
        if ($element->hasAttribute('style')) {
            fail("Reference application contains an inline style in $path.");
        }
        if (strtolower($element->tagName) === 'form' && $element->getAttribute('action') !== '') {
            fail("Reference application contains a navigable preview form in $path.");
        }
        foreach (element_class_names($element) as $className) {
            if (!str_starts_with($className, 'dct-')) {
                fail("Reference application contains a private class in $path: .$className");
            }
        }
        foreach ($element->attributes as $attribute) {
            if (str_starts_with(strtolower($attribute->name), 'data-') && !str_starts_with(strtolower($attribute->name), 'data-dct-')) {
                fail("Reference application contains a private data attribute in $path: {$attribute->name}");
            }
        }
    }
    $required = [
        'navigation' => ['.dct-navbar'],
        'page title' => ['.dct-display', '.dct-title'],
        'table' => ['.dct-table'],
        'form control' => ['.dct-input', '.dct-select'],
        'message' => ['.dct-message'],
        'dialog' => ['.dct-dialog'],
    ];
    foreach ($required as $label => $classes) {
        $found = false;
        foreach ($classes as $class) {
            $query = './/*[contains(concat(" ", normalize-space(@class), " "), " ' . ltrim($class, '.') . ' ")]';
            $found = $found || ($xpath->query($query, $root)?->length ?? 0) > 0;
        }
        if (!$found) {
            fail("Reference application lacks its $label in $path.");
        }
    }
    $cards = $xpath->query('.//*[contains(concat(" ", normalize-space(@class), " "), " dct-card ")]', $root);
    if (($cards?->length ?? 0) < 3) {
        fail("Reference application must compose at least three KPI/content cards in $path.");
    }
    if (($xpath->query('.//*[@data-dct-density="compact"]', $root)?->length ?? 0) === 0) {
        fail("Reference application must demonstrate compact density in $path.");
    }
}

function validate_copyable_snippet(string $source, array $manifest, string $label): void
{
    if (!str_contains($source, '<')) {
        return;
    }
    $previous = libxml_use_internal_errors(true);
    $document = new DOMDocument();
    $loaded = $document->loadHTML(
        '<!doctype html><html><body><div id="dct-snippet-root">' . $source . '</div></body></html>',
        LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR,
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    if (!$loaded) {
        fail("Cannot parse copyable snippet: $label");
    }
    $root = $document->getElementById('dct-snippet-root');
    if (!$root instanceof DOMElement) {
        fail("Cannot locate copyable snippet root: $label");
    }

    $validator = new DctcssContractValidator($manifest['api']);
    $diagnostics = $validator->validateElements($root->getElementsByTagName('*'), $label);
    if ($diagnostics !== [])
    {
        $first = $diagnostics[0];
        fail("Copyable snippet $label:{$first['line']} [{$first['code']}] {$first['message']}");
    }
}

function validate_documented_api(string $contents, array $manifest, string $label): void
{
    $knownClasses = array_fill_keys(array_merge($manifest['classNames'], $manifest['modifierNames']), true);
    $knownTokens = array_fill_keys($manifest['tokens'], true);
    $knownAnimations = array_fill_keys($manifest['animations'], true);
    foreach ($manifest['unavailable'] as $name) {
        if (str_starts_with($name, '.dct-')) {
            $knownClasses[$name] = true;
        } elseif (str_starts_with($name, '--dct-')) {
            $knownTokens[$name] = true;
        } elseif (str_starts_with($name, 'dct-')) {
            $knownAnimations[$name] = true;
        }
    }
    foreach (['dct-reset', 'dct-tokens', 'dct-base', 'dct-layout', 'dct-components', 'dct-utilities', 'dct-themes'] as $layer) {
        $knownAnimations[$layer] = true;
    }
    $patterns = [
        ['~(?<![a-z0-9_-])\.dct-[a-z0-9-]+(?:/[0-9]+)?(?![a-z0-9_-])~i', $knownClasses, 'class or modifier'],
        ['~(?<![a-z0-9_-])--dct-[a-z0-9-]+(?![a-z0-9_-])~i', $knownTokens, 'token'],
        ['~(?<![.a-z0-9_-])dct-[a-z0-9-]+(?![a-z0-9_-])~', $knownAnimations, 'animation'],
    ];
    foreach (preg_split('/\R/', $contents) as $line) {
        $decodedLine = html_entity_decode($line, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        preg_match_all('/\bclass=["\']([^"\']+)["\']/', $decodedLine, $classAttributes);
        foreach ($classAttributes[1] as $classAttribute) {
            foreach (preg_split('/\s+/', trim($classAttribute)) as $className) {
                if (str_starts_with($className, 'dct-') && !isset($knownClasses[".$className"])) {
                    fail("$label contains an uninventoried dctcss class or modifier: .$className");
                }
            }
        }
        foreach ($patterns as [$pattern, $known, $kind]) {
            $searchLine = $kind === 'animation'
                ? preg_replace('/\bclass=["\'][^"\']*["\']/', '', strip_tags($decodedLine))
                : $decodedLine;
            preg_match_all($pattern, $searchLine, $matches);
            foreach (array_unique($matches[0]) as $name) {
                if (isset($known[$name])) {
                    continue;
                }
                if ($kind === 'animation' && isset($knownClasses[".$name"])
                    && preg_match('~\bclassList\.(?:add|remove|toggle|contains)\(\s*["\']' . preg_quote($name, '~') . '["\']~', $searchLine) === 1)
                {
                    continue;
                }
                $plainLine = strtolower(html_entity_decode(strip_tags($line), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                if (preg_match('/\bno\s+(?:existe(?:n)?|inventes|publica(?:n)?|disponible)\b/', $plainLine) === 1) {
                    continue;
                }
                fail("$label contains an uninventoried dctcss $kind: $name");
            }
        }
    }
}
