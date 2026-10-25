#!/bin/sh
# Checks the tree: composer.json requires every package the generator's own
# composer.json requires, with the same constraint (scripts/generate.sh keeps
# that one in build/), the dependencies install, and both namespaces autoload.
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
		\$need = json_decode(file_get_contents(\"/repo/build/generator-composer.json\"), true)[\"require\"];
		\$have = json_decode(file_get_contents(\"/repo/composer.json\"), true)[\"require\"];
		\$problems = [];
		foreach (\$need as \$name => \$constraint) {
			if ((\$have[\$name] ?? null) !== \$constraint) {
				\$problems[] = \"\$name: the generator needs \$constraint, composer.json has \" . (\$have[\$name] ?? \"nothing\");
			}
		}
		if (\$problems) { fwrite(STDERR, \"composer.json differs from what the generator needs:\n  \" . implode(\"\n  \", \$problems) . \"\n\"); exit(1); }" &&
	cp -r /repo /tmp/build &&
	cd /tmp/build &&
	composer install --no-interaction --no-progress --quiet &&
	php -r "require \"/tmp/build/vendor/autoload.php\"; new \Uru\Sdk\V1\Api\VmsApi(); new \Uru\Sdk\Exception\NotFoundException(\"x\"); echo \"PHP_SDK_OK\n\";"'
