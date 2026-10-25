#!/bin/sh
# Releases the SDK for the version in spec/VERSION: regenerates lib/ from
# spec/openapi.json, stamps the version into composer.json, validates, runs the
# unit tests, adds a CHANGELOG heading, commits all of it as "SDK <version>",
# tags v<version> on that commit and pushes both. Never forces a push.
#
#   scripts/release.sh
#
# A version that already has its tag is a no-op, and so is the placeholder
# version 0.0.0 the repository starts from. If validation or a test fails,
# nothing is committed or tagged.
#
#   URU_SDK_DRY_RUN=1  commit and tag locally, push nothing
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
line=${base%.*}

if [ "$version" = 0.0.0 ]; then
	echo "spec/VERSION is the placeholder 0.0.0: nothing to release"
	exit 0
fi
if git rev-parse -q --verify "refs/tags/$tag" >/dev/null; then
	echo "$tag is already released: nothing to do"
	exit 0
fi

scripts/generate.sh spec/openapi.json

sed -i.bak "s/^    \"version\": \".*\",/    \"version\": \"$version\",/" composer.json
rm composer.json.bak

scripts/validate.sh
scripts/test.sh

# The heading goes above the newest older one, or at the end of the file.
if ! grep -q "^## $version\$" CHANGELOG.md; then
	awk -v v="$version" -v l="$line" '
		BEGIN { entry = "## " v "\n\nBuilt from the Uru " l " release line.\n" }
		/^## / && !done { print entry; done = 1 }
		{ print }
		END { if (!done) printf "\n%s", entry }' CHANGELOG.md >CHANGELOG.md.new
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
	exit 0
fi
git push --atomic origin "HEAD:refs/heads/$(git rev-parse --abbrev-ref HEAD)" "refs/tags/$tag"
