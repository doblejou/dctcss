#!/bin/sh
set -eu

usage() {
  printf '%s\n' 'Uso: sh scripts/check-secrets.sh check | staged | history [REVISION...] | artifacts DIRECTORIO...' >&2
  exit 2
}

mode=${1:-}
[ -n "$mode" ] || usage
shift

if ! command -v gitleaks >/dev/null 2>&1; then
  printf '%s\n' 'Falta Gitleaks.' >&2
  exit 127
fi

case "$mode" in
  check)
    [ "$#" -eq 0 ] || usage
    ;;
  staged)
    [ "$#" -eq 0 ] || usage
    exec gitleaks protect --staged --redact --no-banner
    ;;
  history)
    revisions=--all
    for revision do
      case "$revision" in
        ''|*[!0-9a-f]*) usage ;;
      esac
      revisions="$revisions $revision"
    done
    exec gitleaks detect --redact --no-banner --log-opts="$revisions"
    ;;
  artifacts)
    [ "$#" -gt 0 ] || usage
    for directory do
      gitleaks detect --redact --no-banner --no-git --source "$directory"
    done
    ;;
  *) usage ;;
esac
