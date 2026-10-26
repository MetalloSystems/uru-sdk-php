#!/bin/sh
# Creates the GitHub Release of a version: titled v<version>, with its CHANGELOG
# entry as the notes, a pre-release for a release candidate, and not the latest
# release when the version is not on main (a patch of an older release line).
# Does nothing when the Release exists, so it also backfills a tag that has none.
#
#   scripts/github-release.sh <version>
#
# The notes come from the CHANGELOG at the tag. Needs the gh CLI and GH_TOKEN with
# contents: write.
#
#   URU_SDK_DRY_RUN=1  print the gh command instead of running it, and the notes
#                      from the CHANGELOG in the working tree if the tag is missing
set -eu

[ $# -eq 1 ] || { echo "usage: $0 <version>" >&2; exit 2; }
root=$(cd "$(dirname "$0")/.." && pwd)
cd "$root"
version=$1
tag=v$version

dry=${URU_SDK_DRY_RUN:-}
if [ "$dry" != 1 ] && gh release view "$tag" >/dev/null 2>&1; then
	echo "$tag already has a GitHub Release: nothing to do"
	exit 0
fi

mkdir -p build
work=$(mktemp -d build/github-release.XXXXXX)
trap 'rm -rf "$work"' EXIT
if git rev-parse -q --verify "refs/tags/$tag" >/dev/null; then
	git show "$tag:CHANGELOG.md" >"$work/CHANGELOG.md"
else
	cp CHANGELOG.md "$work/CHANGELOG.md"
fi
scripts/changelog-entry.sh "$version" "$work/CHANGELOG.md" >"$work/notes.md"

flags=
case $version in
*-rc.*) flags=" --prerelease" ;;
*)
	# main's releases are the latest one. A release line's patches are not.
	git merge-base --is-ancestor "$tag" origin/main 2>/dev/null || flags=" --latest=false"
	;;
esac

if [ "$dry" = 1 ]; then
	echo "dry run: gh release create $tag --title $tag --notes-file <the CHANGELOG entry of $version> --verify-tag$flags"
	cat "$work/notes.md"
	exit 0
fi
# shellcheck disable=SC2086 # the flags are meant to split
gh release create "$tag" --title "$tag" --notes-file "$work/notes.md" --verify-tag $flags
