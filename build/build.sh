#!/usr/bin/env bash
# Gera dist/com_pescwebform-<versão>.zip e dist/update.xml (com sha256) a partir de src/.
set -euo pipefail
cd "$(dirname "$0")/.."
VERSION=$(sed -n 's:.*<version>\(.*\)</version>.*:\1:p' src/pescwebform.xml | head -1)
REPO=${GITHUB_REPOSITORY:-SEU-USUARIO/pescwebform}
mkdir -p dist
ZIP="dist/com_pescwebform-${VERSION}.zip"
rm -f "$ZIP"
(cd src && zip -qr "../$ZIP" . -x '*.DS_Store')
SHA=$(sha256sum "$ZIP" | cut -d' ' -f1)
sed -e "s#__VERSION__#${VERSION}#g" -e "s#__REPO__#${REPO}#g" -e "s#__SHA256__#${SHA}#g" build/update.xml.tpl > dist/update.xml
echo "Versão:  ${VERSION}"
echo "Pacote:  ${ZIP}"
echo "SHA-256: ${SHA}"
echo "Update:  dist/update.xml  (hospede em https://pescweb.com/updates/pescwebform/update.xml)"
