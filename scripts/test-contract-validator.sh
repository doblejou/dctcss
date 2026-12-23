#!/bin/sh

set -eu

SCRIPT_DIR=$(CDPATH='' cd -- "$(dirname -- "$0")" && pwd)
ROOT_DIR=$(CDPATH='' cd -- "$SCRIPT_DIR/.." && pwd)
VALIDATOR=${1:-"$SCRIPT_DIR/dctcss-validate.php"}
MANIFEST=${2:-"$ROOT_DIR/src/dctcss-api.json"}
FIXTURES="$SCRIPT_DIR/tests/contract-validator"
TEMP_DIR=$(mktemp -d -- "${TMPDIR:-/tmp}/dctcss-contract.XXXXXX")
trap 'rm -rf "$TEMP_DIR"' EXIT HUP INT TERM

expect_invalid() {
  label=$1
  html=$2
  printf '%s\n' "$html" > "$TEMP_DIR/invalid-case.html"
  expect_contract_error "$label" "$TEMP_DIR/invalid-case.html"
}

expect_contract_error() {
  status=0
  php "$VALIDATOR" --manifest "$MANIFEST" "$2" >/dev/null 2>"$TEMP_DIR/error" || status=$?
  if [ "$status" != 1 ]; then
    cat "$TEMP_DIR/error" >&2
    printf 'contract-validator: expected exit 1 for %s, got %s\n' "$1" "$status" >&2
    exit 1
  fi
}

php "$VALIDATOR" --manifest "$MANIFEST" "$FIXTURES/valid.html" >/dev/null
expect_contract_error 'invalid fixture' "$FIXTURES/invalid.html"
json=$(php "$VALIDATOR" --manifest "$MANIFEST" --format json "$FIXTURES/valid.html")
# PHP source is intentionally single-quoted against shell expansion.
# shellcheck disable=SC2016
php -r '$result = json_decode($argv[1], true, 512, JSON_THROW_ON_ERROR); if (($result["valid"] ?? null) !== true || ($result["filesChecked"] ?? null) !== 1) exit(1);' -- "$json"

expect_invalid 'an unknown dctcss class' '<div class="dct-invented"></div>'
expect_invalid 'card without destination' '<a class="dct-card"><div class="dct-card-body">Pedidos</div></a>'
expect_invalid 'interactive linked card' '<a class="dct-card" href="/"><div class="dct-card-body"><div><button type="button">Editar</button></div></div></a>'
expect_invalid 'link inside linked card' '<a class="dct-card" href="/"><div class="dct-card-body"><a href="/edit">Editar</a></div></a>'
expect_invalid 'focusable child of linked card' '<a class="dct-card" href="/"><div class="dct-card-body" tabindex="-1">Pedidos</div></a>'
expect_invalid 'invalid toggle state' '<button class="dct-button" type="button" aria-pressed="wrong">Seguir</button>'
expect_invalid 'toggle on navigation link' '<a class="dct-button" href="/" aria-pressed="true">Inicio</a>'
cat > "$TEMP_DIR/toggles.html" <<'HTML'
<a class="dct-card" href="/"><div class="dct-card-body"><strong>Pedidos</strong></div></a>
<article class="dct-card"><div class="dct-card-body">
  <button type="button" class="dct-button" aria-pressed="true">Seguir</button>
  <button type="button" class="dct-button" aria-pressed="false">Destacar</button>
  <button type="button" class="dct-button" aria-pressed="mixed">Todos</button>
</div></article>
HTML
php "$VALIDATOR" --manifest "$MANIFEST" "$TEMP_DIR/toggles.html" >/dev/null
expect_invalid 'chip without choice' '<label class="dct-is-chip"><input type="checkbox">Activo</label>'
expect_invalid 'segment without distribution' '<span class="dct-progress-segment"></span>'
expect_invalid 'empty distribution' '<div class="dct-progress-stacked" aria-hidden="true"></div>'
expect_invalid 'actions outside table' '<div class="dct-is-actions"></div>'
expect_invalid 'filters without bar' '<div class="dct-filter-actions"></div>'
expect_invalid 'jump without controls' '<nav class="dct-pagination" aria-label="Páginas"><ul class="dct-pagination-list"></ul><form class="dct-pagination-jump"></form></nav>'
expect_invalid 'an unknown dctcss attribute' '<div data-dct-invented="true"></div>'
expect_invalid 'a blank accessible name' '<progress class="dct-progress" max="10" aria-label="  "></progress>'
expect_invalid 'an empty accessible name reference' '<progress class="dct-progress" max="10" aria-labelledby=""></progress>'
expect_invalid 'a reference that supplies no accessible name' '<meta charset="utf-8"><button class="dct-button dct-is-icon-only" type="button" aria-labelledby="label"><svg class="dct-icon" aria-hidden="true"></svg></button><span id="label">&nbsp;<span hidden>No es el nombre</span></span>'
expect_invalid 'a missing error description' '<div class="dct-field dct-is-error"><input aria-invalid="true" aria-describedby=""></div>'
expect_invalid 'an error description referencing empty content' '<div class="dct-field dct-is-error"><input aria-invalid="true" aria-describedby="hint"><p id="hint"></p></div>'
expect_invalid 'a non-button popover trigger' '<span popovertarget="p">Open</span><div class="dct-popover" id="p" popover>Details</div>'
expect_invalid 'an invalid dctcss attribute value' '<div data-dct-theme="sepia"></div>'
expect_invalid 'hover elevation without a button base' '<button class="dct-is-hover-elevated" type="button">Save</button>'
expect_invalid 'hover elevation on a card' '<article class="dct-card dct-is-hover-elevated"><div class="dct-card-body">Card</div></article>'

printf '%s\n' '<button class="dct-button dct-is-hover-elevated" type="button">Save</button><a class="dct-button dct-is-secondary dct-is-hover-elevated" href="/docs">Docs</a>' > "$TEMP_DIR/hover-elevated.html"
php "$VALIDATOR" --manifest "$MANIFEST" "$TEMP_DIR/hover-elevated.html" >/dev/null

cat > "$TEMP_DIR/accessible-references.html" <<'HTML'
<button class="dct-button dct-is-icon-only" type="button" aria-labelledby="empty named">
  <svg class="dct-icon" aria-hidden="true"></svg>
</button>
<span id="empty"></span>
<span id="named" hidden><img alt="Abrir ficha" src="documento.svg"></span>
<div class="dct-field dct-is-error">
  <input aria-invalid="true" aria-describedby="hint">
  <p class="dct-help" id="hint">Indica el importe.</p>
</div>
HTML
php "$VALIDATOR" --manifest "$MANIFEST" "$TEMP_DIR/accessible-references.html" >/dev/null

printf '%s\n' 'Contract validator checks passed.'
