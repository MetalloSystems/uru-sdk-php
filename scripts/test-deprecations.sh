#!/bin/sh
# Proves, from two small fixture specs (tests/fixtures), that a deprecated operation
# and property are flagged in the generated client, that the CHANGELOG entry lists
# them and what else changed, and that the previous release is found right.
#
#   scripts/test-deprecations.sh
#
# Needs docker.
set -eu

root=$(cd "$(dirname "$0")/.." && pwd)
. "$root/scripts/pins.sh"
fail() { echo "FAIL: $*" >&2; exit 1; }
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT

# The release a version is compared with: a final release with the previous final
# release, a release candidate with the newest release of any kind below it.
# Release candidates sort below their final release, and by number.
(
	cd "$tmp"
	git init -q
	git -c commit.gpgsign=false -c user.name=test -c user.email=test@example.com commit -q --allow-empty -m test
	for v in 0.5.0 0.5.1 0.6.0-rc.2 0.6.0-rc.10 0.6.0-rc.1; do git -c tag.gpgsign=false tag "v$v"; done
)
previous() {
	got=$(cd "$tmp" && "$root/scripts/previous-version.sh" "$1")
	[ "$got" = "$2" ] || fail "the release before $1 is '$got', want '$2'"
}
previous 0.6.0 0.5.1
previous 0.6.0-rc.10 0.6.0-rc.2
previous 0.6.0-rc.2 0.6.0-rc.1
previous 0.6.0-rc.1 0.5.1
previous 0.5.1 0.5.0
previous 0.5.0 ""
previous 0.7.0 0.5.1
previous 0.7.0-rc.1 0.6.0-rc.10

# The CHANGELOG entry.
fixtures=$root/tests/fixtures
entry=$("$root/scripts/changelog.sh" 0.6.0 "$fixtures/spec-new.json" 0.5.0 "$fixtures/spec-old.json")
has() { printf '%s\n' "$entry" | grep -Fqx -- "$1" || fail "the entry lacks the line: $1"; }
has "## 0.6.0"
has "Built from the Uru 0.6 release line."
has "Supports: Uru 0.6.x."
has "### Deprecations"
has '- `GET /things`: endpoint deprecated'
has '- `GET /things`: response property `data/legacy` deprecated'
has '- `GET /gadgets`: endpoint deprecated with sunset date `2027-01-01`'
has "### API changes since 0.5.0"
has "#### GET /widgets"
has "- endpoint added"
printf '%s\n' "$entry" | grep -Fq "Info" && fail "the entry has oasdiff's Info footer"
same=$("$root/scripts/changelog.sh" 0.6.1 "$fixtures/spec-new.json" 0.6.0 "$fixtures/spec-new.json")
printf '%s\n' "$same" | grep -Fqx "No API changes." || fail "the same spec twice should say: No API changes."
printf '%s\n' "$same" | grep -Fq "### Deprecations" && fail "the same spec twice has Deprecations"
sed 's/Fixture API/Fixture API renamed/' "$fixtures/spec-new.json" >"$tmp/spec-renamed.json"
renamed=$("$root/scripts/changelog.sh" 0.6.1 "$tmp/spec-renamed.json" 0.6.0 "$fixtures/spec-new.json")
printf '%s\n' "$renamed" | grep -Fqx "No API changes." || fail "specs that differ without an API change should say: No API changes."
first=$("$root/scripts/changelog.sh" 0.6.0 "$fixtures/spec-new.json")
printf '%s\n' "$first" | grep -Fqx "First release of this SDK." || fail "the first release should say so"
major=$("$root/scripts/changelog.sh" 2.1.0 "$fixtures/spec-new.json")
printf '%s\n' "$major" | grep -Fqx "Supports: Uru 2.x and 1.x." || fail "from Uru 2 an SDK supports N and N-1"

# The generated client: a deprecated operation and property carry @deprecated, the
# others do not.
"$root/scripts/generate.sh" "$fixtures/spec-new.json" "$tmp/out"
run -v "$tmp/out:/gen:ro" "$composer_image" php -r '
	spl_autoload_register(function ($class) {
		$prefix = "Uru\\Sdk\\V1\\";
		if (strncmp($class, $prefix, strlen($prefix)) === 0) {
			require "/gen/lib/" . str_replace("\\", "/", substr($class, strlen($prefix))) . ".php";
		}
	});
	function deprecated(string $class, string $method): bool {
		return str_contains((new ReflectionMethod($class, $method))->getDocComment(), "@deprecated");
	}
	$api = "Uru\\Sdk\\V1\\Api\\ThingsApi";
	$model = "Uru\\Sdk\\V1\\Model\\Thing";
	$checks = [
		"the deprecated operation is not flagged" => deprecated($api, "listThings"),
		"the deprecated operation is not flagged on its WithHttpInfo method" => deprecated($api, "listThingsWithHttpInfo"),
		"an operation that is not deprecated is flagged" => !deprecated($api, "getThing"),
		"the deprecated property getter is not flagged" => deprecated($model, "getLegacy"),
		"the deprecated property setter is not flagged" => deprecated($model, "setLegacy"),
		"a property that is not deprecated is flagged" => !deprecated($model, "getId"),
	];
	foreach ($checks as $what => $ok) {
		if (!$ok) { fwrite(STDERR, "FAIL: $what\n"); exit(1); }
	}
	echo "DEPRECATIONS_OK\n";'
