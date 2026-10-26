#!/bin/sh
# Releases the SDK for the version in spec/VERSION: regenerates lib/ from
# spec/openapi.json, stamps the version into composer.json, validates, runs the
# unit tests, adds a CHANGELOG heading, commits all of it as "SDK <version>",
# tags v<version> on that commit and pushes both, then creates its GitHub Release
# (scripts/github-release.sh). Never forces a push.
#
#   scripts/release.sh
#
# A version that already has its tag only gets its GitHub Release, if it has none,
# so a rerun backfills it. The placeholder version 0.0.0 the repository starts from
# releases nothing. If validation or a test fails, nothing is committed or tagged.
#
#   URU_SDK_DRY_RUN=1  commit and tag locally, push nothing, print the gh command
#
# Needs docker and a checkout with its tags.
set -eu

root=$(cd "$(dirname "$0")/.." && pwd)
cd "$root"
. "$root/scripts/pins.sh"

version=$(cat spec/VERSION)
check_version "$version"
tag=v$version
base=${version%%-*}

if [ "$version" = 0.0.0 ]; then
	echo "spec/VERSION is the placeholder 0.0.0: nothing to release"
	exit 0
fi
if git rev-parse -q --verify "refs/tags/$tag" >/dev/null; then
	echo "$tag is already released: nothing to do"
	scripts/github-release.sh "$version"
	exit 0
fi

scripts/generate.sh spec/openapi.json

sed -i.bak "s/^    \"version\": \".*\",/    \"version\": \"$version\",/" composer.json
rm composer.json.bak

scripts/validate.sh
scripts/test-deprecations.sh
scripts/test.sh 8.1
scripts/test.sh

# The entry goes above the newest older one, or at the end of the file.
if ! grep -q "^## $version\$" CHANGELOG.md; then
	mkdir -p build
	work=$(mktemp -d build/release.XXXXXX)
	trap 'rm -rf "$work"' EXIT
	previous=$(scripts/previous-version.sh "$version")
	if [ -n "$previous" ]; then
		git show "v$previous:spec/openapi.json" >"$work/previous-spec.json"
		scripts/changelog.sh "$version" spec/openapi.json "$previous" "$work/previous-spec.json" >"$work/entry.md"
	else
		scripts/changelog.sh "$version" spec/openapi.json >"$work/entry.md"
	fi
	awk -v entry="$work/entry.md" '
		/^## / && !done { while ((getline l < entry) > 0) print l; print ""; done = 1 }
		{ print }
		END { if (!done) { print ""; while ((getline l < entry) > 0) print l } }' CHANGELOG.md >CHANGELOG.md.new
	mv CHANGELOG.md.new CHANGELOG.md
fi

git config user.name >/dev/null || git config user.name "Metallo SDK CI"
git config user.email >/dev/null || git config user.email "sdk-ci@metallo.systems"
git add lib composer.json CHANGELOG.md
git commit --allow-empty -q -m "SDK $version"
git tag -a -m "SDK $version" "$tag"
git log -1 --stat --format='commit %H%n%s'
echo "tag $tag -> $(git rev-parse --short "$tag^{commit}")"

if [ "${URU_SDK_DRY_RUN:-}" = 1 ]; then
	echo "dry run: nothing pushed"
	scripts/github-release.sh "$version"
	exit 0
fi
git push --atomic origin "HEAD:refs/heads/$(git rev-parse --abbrev-ref HEAD)" "refs/tags/$tag"
scripts/github-release.sh "$version"
