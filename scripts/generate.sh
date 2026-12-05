#!/bin/sh
# Regenerates lib/, the generated client (namespace Uru\Sdk\V1), in place from an
# OpenAPI spec.
#
#   scripts/generate.sh <spec-path> [<out-dir>]
#
# With <out-dir> the client is written to <out-dir>/lib instead, which the tests
# use. The generator's own composer.json is kept in build/ for scripts/validate.sh,
# which checks that ours lists what it needs. Needs docker.
set -eu

[ $# -ge 1 ] && [ $# -le 2 ] || { echo "usage: $0 <spec-path> [<out-dir>]" >&2; exit 2; }
root=$(cd "$(dirname "$0")/.." && pwd)
. "$root/scripts/pins.sh"
spec=$(cd "$(dirname "$1")" && pwd)/$(basename "$1")
version=$(cat "$root/spec/VERSION")
check_version "$version"
out=$root
if [ $# -eq 2 ]; then
	mkdir -p "$2"
	out=$(cd "$2" && pwd)
fi

# A directory of its own, so two runs in one checkout never share files.
mkdir -p "$root/build"
gen=$(mktemp -d "$root/build/generated.XXXXXX")
trap 'rm -rf "$gen"' EXIT
run -v "$spec:/spec/openapi.json:ro" \
	-v "$root/scripts/templates/php:/templates:ro" \
	-v "$gen:/out" \
	"$generator" generate \
	-i /spec/openapi.json -g php -t /templates -o /out \
	--additional-properties="invokerPackage=Uru\\Sdk\\V1,composerPackageName=metallo-systems/uru-sdk,artifactVersion=$version"

rm -rf "$out/lib"
mv "$gen/lib" "$out/lib"
cp "$gen/composer.json" "$root/build/generator-composer.json"
