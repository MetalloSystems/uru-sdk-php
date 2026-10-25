#!/bin/sh
# Runs the unit tests of the hand-written layer against the generated client.
#
#   scripts/test.sh
#
# Needs docker.
set -eu

root=$(cd "$(dirname "$0")/.." && pwd)
. "$root/scripts/pins.sh"

run -v "$root:/repo:ro" "$composer_image" sh -c '
	cp -r /repo /tmp/build &&
	cd /tmp/build &&
	composer install --no-interaction --no-progress --quiet &&
	vendor/bin/phpunit -c phpunit.xml'
