#!/bin/sh
set -eu
cd "$(dirname "$0")"
case "${1:-2}" in
  1) root=.sandbox/old/grav; port=19471; php=php82 ;;
  2) root=.sandbox/grav-admin; port=19472; php=php ;;
  *) exit 2 ;;
esac
plugin="$root/user/plugins/plandalf"
mkdir -p "$plugin"
cp Elements.php plandalf.php plandalf.yaml blueprints.yaml "$plugin/"
cd "$root"
"$php" bin/grav clearcache
exec "$php" -S "127.0.0.1:$port" system/router.php
