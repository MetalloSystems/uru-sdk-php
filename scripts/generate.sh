#!/bin/sh
# Regenerates lib/, the generated client (namespace Uru\Sdk\V1), in place from an
# OpenAPI spec.
#
#   scripts/generate.sh <spec-path>
#
# The generator's own composer.json is kept in build/ for scripts/validate.sh,
# which checks that ours lists what it needs. Needs docker.
set -eu

[ $# -eq 1 ] || { echo "usage: $0 <spec-path>" >&2; exit 2; }
root=$(cd "$(dirname "$0")/.." && pwd)
. "$root/scripts/pins.sh"
spec=$(cd "$(dirname "$1")" && pwd)/$(basename "$1")
version=$(cat "$root/spec/VERSION")
check_version "$version"

gen=$root/build/generated
rm -rf "$gen"
mkdir -p "$gen"
run -v "$spec:/spec/openapi.json:ro" \
	-v "$root/scripts/templates/php:/templates:ro" \
	-v "$gen:/out" \
	"$generator" generate \
	-i /spec/openapi.json -g php -t /templates -o /out \
	--additional-properties="invokerPackage=Uru\\Sdk\\V1,composerPackageName=metallosystems/uru-sdk,artifactVersion=$version"

rm -rf "$root/lib"
mv "$gen/lib" "$root/lib"
cp "$gen/composer.json" "$root/build/generator-composer.json"
rm -rf "$gen"
