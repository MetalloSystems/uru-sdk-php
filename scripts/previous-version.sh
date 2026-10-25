#!/bin/sh
# Prints the newest released version below <version> among the tags reachable from
# HEAD, or nothing when there is none. A release candidate sorts below its final
# release, and its number sorts as a number (rc.10 above rc.2).
#
#   scripts/previous-version.sh <version>
set -eu

[ $# -eq 1 ] || { echo "usage: $0 <version>" >&2; exit 2; }

# A sortable string: major, minor, patch, 0 for an rc or 1 for a final, the rc number.
key() {
	printf '%s\n' "$1" | awk -F'[.-]' '{ rc = ($4 == "rc") ? $5 : -1; printf "k%05d%05d%05d%d%05d\n", $1, $2, $3, (rc < 0), (rc < 0 ? 0 : rc) }'
}
below() {
	awk -v a="$1" -v b="$2" 'BEGIN { exit !(a < b) }'
}

current=$(key "$1")
best=
bestkey=
for tag in $(git tag --merged HEAD --list 'v*'); do
	version=${tag#v}
	printf '%s\n' "$version" | grep -Eq '^[0-9]+\.[0-9]+\.[0-9]+(-rc\.[0-9]+)?$' || continue
	k=$(key "$version")
	below "$k" "$current" || continue
	if [ -z "$bestkey" ] || below "$bestkey" "$k"; then
		best=$version
		bestkey=$k
	fi
done
[ -z "$best" ] || printf '%s\n' "$best"
