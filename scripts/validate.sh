#!/bin/sh
# Checks the tree: composer.json lists every package the generator's own
# composer.json requires (scripts/generate.sh keeps that one in build/), the
# dependencies install, and both namespaces autoload.
#
#   scripts/validate.sh
#
# Needs docker.
set -eu

root=$(cd "$(dirname "$0")/.." && pwd)
. "$root/scripts/pins.sh"
[ -f "$root/build/generator-composer.json" ] || { echo "run scripts/generate.sh first" >&2; exit 2; }

run -v "$root:/repo:ro" "$composer_image" sh -c '
	php -r "
		\$need = array_keys(json_decode(file_get_contents(\"/repo/build/generator-composer.json\"), true)[\"require\"]);
		\$have = array_keys(json_decode(file_get_contents(\"/repo/composer.json\"), true)[\"require\"]);
		\$missing = array_diff(\$need, \$have);
		if (\$missing) { fwrite(STDERR, \"composer.json lacks what the generator needs: \" . implode(\", \", \$missing) . \"\n\"); exit(1); }" &&
	cp -r /repo /tmp/build &&
	cd /tmp/build &&
	composer install --no-interaction --no-progress --quiet &&
	php -r "require \"/tmp/build/vendor/autoload.php\"; new \Uru\Sdk\V1\Api\VmsApi(); new \Uru\Sdk\Exception\NotFoundException(\"x\"); echo \"PHP_SDK_OK\n\";"'
