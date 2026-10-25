#!/bin/sh
# Runs examples/quickstart.php in the pinned PHP image against a control plane.
#
#   URU_URL=... URU_CLIENT_ID=... URU_CLIENT_SECRET=... scripts/example.sh
#
# DOCKER_NETWORK_ARGS is added to `docker run`: `--network host` on Linux, where
# the control plane listens on the host's loopback. Elsewhere leave it empty and
# give a URL the container can reach, such as http://host.docker.internal:PORT.
# Exits 0 only if the example succeeded; its last line is "quickstart deleted".
set -eu

root=$(cd "$(dirname "$0")/.." && pwd)
. "$root/scripts/pins.sh"
: "${URU_URL:?}" "${URU_CLIENT_ID:?}" "${URU_CLIENT_SECRET:?}"

# shellcheck disable=SC2086 # the arguments are meant to split
run ${DOCKER_NETWORK_ARGS:-} -v "$root:/repo:ro" \
	-e URU_URL -e URU_CLIENT_ID -e URU_CLIENT_SECRET \
	"$composer_image" sh -c '
		cp -r /repo /tmp/sdk &&
		cd /tmp/sdk &&
		composer install --quiet --no-interaction &&
		php examples/quickstart.php'
