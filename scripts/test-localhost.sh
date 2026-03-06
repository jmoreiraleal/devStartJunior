#!/usr/bin/env bash
set -euo pipefail

check_url() {
  local name="$1"
  local url="$2"

  if curl -sS -I "$url" >/dev/null 2>&1; then
    echo "[OK] $name respondeu em $url"
  else
    echo "[ERRO] $name não respondeu em $url"
  fi
}

check_url "Backend" "http://localhost:8000"
check_url "Frontend" "http://localhost:5173"
