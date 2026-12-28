#!/usr/bin/env bash
# Roda todos os testes. Requer PHP 8.1+ (com mbstring) e, para o construtor, Node 18+ com jsdom (npm i jsdom).
set -u
cd "$(dirname "$0")"
fail=0
for t in test_helpers test_site test_pix test_donate test_script; do
  out=$(php "$t.php" 2>&1); echo "$out"
  echo "$out" | grep -q FAIL && fail=1
  echo "$out" | grep -qiE "fatal|error" && fail=1
done
if command -v node >/dev/null && node -e "require('jsdom')" 2>/dev/null; then
  out=$(node test_builder.js 2>&1); echo "$out"; echo "$out" | grep -q FAIL && fail=1
else
  echo "(teste do construtor ignorado: instale o jsdom com 'npm i jsdom')"
fi
[ "$fail" = 0 ] && echo "TUDO OK" || { echo "HÁ FALHAS"; exit 1; }
