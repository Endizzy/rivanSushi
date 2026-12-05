#!/bin/bash
set -e
categories=(
  "Akcija:akcija"
  "Pusdienām:pusdienam"
  "Siltie:siltie"
  "Seti:seti"
  "Mini seti:mini-seti"
  "Rolli:rolli"
  "Maki:maki"
  "Zupas:zupas"
  "Uzkodas:uzkodas"
  "Nigiri:nigiri"
  "Dzērieni:dzerieni"
  "Piedevas:piedevas"
)

for item in "${categories[@]}"; do
  name="${item%%:*}"
  slug="${item##*:}"
  if wp term list product_cat --field=slug --allow-root | grep -qx "$slug"; then
    echo "exists: $slug"
  else
    wp term create product_cat "$name" --slug="$slug" --allow-root
  fi
done
