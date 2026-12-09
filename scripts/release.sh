#!/bin/sh
set -eu

root=$(CDPATH='' cd -- "$(dirname -- "$0")/.." && pwd -P)

fail() { printf 'release: %s\n' "$*" >&2; exit 1; }

usage() {
    printf '%s\n' \
        'Uso: sh scripts/release.sh prepare REMOTO CLON_NUEVO ARCHIVO...' \
        '     sh scripts/release.sh publish CLON_PREPARADO' >&2
    exit 2
}

check_paths() {
    for path do
        case "$path" in
            .env.example) ;;
            ''|-*|/*|.env*|*/.env*|.git|.git/*|*/.git|*/.git/*|.ai-rules|.ai-rules/*|.agents|.agents/*|.deploy|.deploy/*|dist|dist/*|public|public/*|skills/dctcss/references|skills/dctcss/references/*)
                fail "Archivo no seleccionable: $path" ;;
        esac
        [ "$(realpath -m -- "$root/$path")" = "$root/$path" ] && [ ! -L "$root/$path" ] \
            || fail "Indica una ruta relativa normalizada y sin enlaces: $path"
        [ ! -e "$root/$path" ] || [ -f "$root/$path" ] || fail "Selecciona un archivo, no un directorio: $path"
    done
}

prepare() {
    remote=$1
    destination=$2
    shift 2
    clone=$(realpath -m -- "$destination")
    check_paths "$@"
    sh "$root/scripts/prepare-rules-commit.sh" "$remote" "$destination"
    cd -- "$clone"

    # Las reglas se publican como archivos de documentación, aunque su origen sea ejecutable.
    find .ai-rules -type f -exec chmod a-x {} +
    git add -f -A -- .ai-rules/
    for path do
        [ "$(realpath -m -- "$clone/$path")" = "$clone/$path" ] && [ ! -L "$path" ] \
            || fail "La ruta del clon no es un archivo normal: $path"
        if [ -f "$root/$path" ]; then
            [ ! -e "$path" ] || [ -f "$path" ] || fail "La ruta del clon no es un archivo normal: $path"
            mkdir -p -- "$(dirname -- "$path")"
            cp -- "$root/$path" "$path"
            git --literal-pathspecs add -- "$path"
        else
            [ -f "$path" ] || fail "No existe un archivo que copiar o retirar: $path"
            git --literal-pathspecs rm -- "$path"
        fi
    done

    git diff --cached --check
    git diff --cached --quiet && fail 'No hay cambios preparados para publicar.'
    [ -x .githooks/pre-commit ] && [ -x .githooks/pre-push ] || fail 'Faltan los hooks ejecutables del proyecto.'
    git config --local core.hooksPath .githooks

    DCTCSS_ENV=production make build
    tag="v$(cat VERSION)"
    remote_tag=$(git ls-remote --refs origin "refs/tags/$tag")
    [ -z "$remote_tag" ] || fail "La etiqueta $tag ya existe en el remoto."
    DCTCSS_ENV=production make check-release

    git add -- dist/ skills/dctcss/references/
    git diff --cached --check
    sh scripts/check-secrets.sh staged
    git config --local dctcss-release.base "$(git rev-parse HEAD)"
    git config --local dctcss-release.branch "$(git symbolic-ref HEAD)"
    git config --local dctcss-release.remote "$(git remote get-url origin)"
    git config --local dctcss-release.tree "$(git write-tree)"

    git diff --cached --stat
    printf 'Revisa: git -C "%s" diff --cached\n' "$clone"
    printf 'Para publicar: sh scripts/release.sh publish "%s"\n' "$clone"
}

verify_release() {
    temp=$(mktemp -d -- "${TMPDIR:-/tmp}/dctcss-published.XXXXXX")
    trap 'rm -rf -- "$temp"' EXIT
    trap 'exit 1' HUP INT TERM
    mkdir -- "$temp/downloads"
    git archive --output="$temp/dist.tar" "$commit" dist
    tar -xf "$temp/dist.tar" -C "$temp"
    gh release download "$tag" --repo "$remote" --dir "$temp/downloads"
    (cd -- "$temp/downloads" && sha256sum -c SHA256SUMS)
    diff -qr -- "$temp/dist" "$temp/downloads"
}

publish() {
    clone=$(realpath -e -- "$1")
    [ "$clone" != "$root" ] || fail 'Publica desde el clon preparado.'
    cd -- "$clone"
    [ "$(git rev-parse --show-toplevel)" = "$clone" ] || fail 'Indica la raíz del clon preparado.'
    exec 9<"$(git rev-parse --absolute-git-dir)"
    flock -n 9 || fail 'Ya hay una publicación en curso para este clon.'

    tree=$(git config --local --get dctcss-release.tree) || fail 'Ejecuta prepare y revisa el diff antes de publicar.'
    base=$(git config --local --get dctcss-release.base)
    branch=$(git config --local --get dctcss-release.branch)
    remote=$(git config --local --get dctcss-release.remote)
    [ "$(git symbolic-ref HEAD)" = "$branch" ] || fail 'La rama del clon ha cambiado.'
    [ "$(git remote get-url origin)" = "$remote" ] && [ "$(git remote get-url --push origin)" = "$remote" ] \
        || fail 'El remoto del clon ha cambiado.'
    [ "$(git config --get core.hooksPath)" = .githooks ] && [ -x .githooks/pre-commit ] && [ -x .githooks/pre-push ] \
        || fail 'Activa los hooks del proyecto antes de publicar.'
    [ "$(git write-tree)" = "$tree" ] && git diff --quiet \
        && [ -z "$(git ls-files --others --exclude-standard)" ] \
        || fail 'El clon contiene cambios distintos de los revisados en prepare.'
    sh scripts/check-secrets.sh check
    gh auth status --hostname github.com >/dev/null

    tag="v$(cat VERSION)"
    tag_ref="refs/tags/$tag"
    head=$(git rev-parse HEAD)
    remote_refs=$(git ls-remote --refs origin "$branch" "$tag_ref")
    remote_tag=$(printf '%s\n' "$remote_refs" | awk -v ref="$tag_ref" '$2 == ref { print $1 }')
    if [ -z "$remote_tag" ]; then
        remote_head=$(printf '%s\n' "$remote_refs" | awk -v ref="$branch" '$2 == ref { print $1 }')
        [ "$remote_head" = "$base" ] || fail 'La rama remota ha cambiado; prepara un clon nuevo.'
    fi

    if [ "$head" = "$base" ]; then
        [ -z "$remote_tag" ] || fail "La etiqueta $tag ya existe en el remoto."
        git commit -m "Release dctcss ${tag#v}"
    fi

    commit=$(git rev-parse HEAD)
    [ "$(git show -s --format=%P "$commit")" = "$base" ] && [ "$(git rev-parse "$commit^{tree}")" = "$tree" ] \
        || fail 'HEAD no es el commit preparado para esta release.'
    if ! git show-ref --verify --quiet "$tag_ref"; then
        [ -z "$remote_tag" ] || fail "La etiqueta remota $tag no se creó desde este clon."
        git tag -a "$tag" -m "dctcss ${tag#v}"
    fi

    [ "$(git rev-parse "$tag_ref^{commit}")" = "$commit" ] || fail "La etiqueta $tag apunta a otro commit."
    if [ -z "$remote_tag" ]; then
        git -c 'credential.https://github.com.helper=' \
            -c 'credential.https://github.com.helper=!gh auth git-credential' \
            push --atomic --no-follow-tags origin "HEAD:$branch" "$tag_ref"
    else
        [ "$(git rev-parse "$tag_ref")" = "$remote_tag" ] || fail "La etiqueta $tag no coincide con la remota."
    fi

    # Si el push ya se hizo, reanuda la creación o comprueba los adjuntos publicados.
    if ! gh release view "$tag" --repo "$remote" --json url --jq .url; then
        env -u WEB_RELEASE_TAG make github-release
    fi
    state=$(gh release view "$tag" --repo "$remote" --json isDraft,isPrerelease --jq '.isDraft or .isPrerelease')
    [ "$state" = false ] || fail "La release $tag no está publicada como estable."
    verify_release
    printf 'Release %s publicada y verificada.\n' "$tag"
}

case "${1:-}" in
    prepare) [ "$#" -ge 4 ] || usage; shift; prepare "$@" ;;
    publish) [ "$#" -eq 2 ] || usage; publish "$2" ;;
    *) usage ;;
esac
