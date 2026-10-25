#!/bin/sh
# Runs the unit tests of the hand-written layer against the generated client, on
# the PHP of the Composer image (default) or on the oldest PHP the SDK supports.
#
#   scripts/test.sh [latest|8.1]
#
# Needs docker.
set -eu

root=$(cd "$(dirname "$0")/.." && pwd)
. "$root/scripts/pins.sh"

case ${1:-latest} in
latest)
	run -v "$root:/repo:ro" "$composer_image" sh -c '
		cp -r /repo /tmp/build &&
		cd /tmp/build &&
		composer install --no-interaction --no-progress --quiet &&
		vendor/bin/phpunit -c phpunit.xml'
	;;
8.1)
	# The Composer image has no PHP 8.1, so Composer resolves the dependencies for
	# 8.1 there and the tests run in the PHP 8.1 image.
	work=$root/build/php81
	rm -rf "$work"
	mkdir -p "$work"
	tar -C "$root" --exclude=./build --exclude=./vendor --exclude=./composer.lock -cf - . | tar -C "$work" -xf -
	run -v "$work:/work" "$composer_image" sh -c '
		cd /work &&
		composer config platform.php 8.1.0 &&
		composer install --no-interaction --no-progress --quiet'
	run -v "$work:/work:ro" "$php81_image" sh -c '
		cd /work &&
		php -v | head -1 &&
		vendor/bin/phpunit -c phpunit.xml'
	;;
*)
	echo "usage: $0 [latest|8.1]" >&2
	exit 2
	;;
esac
