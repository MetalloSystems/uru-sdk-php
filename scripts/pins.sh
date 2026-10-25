# Sourced by the other scripts. Everything that fixes what a regenerated tree
# looks like lives here, because the drift check and a release only agree while
# the tools are the same. Every image is an exact tag plus its digest, so a tag
# moved upstream cannot change the output. Moving a pin means regenerating and
# reviewing the diff of what it produces. The partial_header.mustache override
# in scripts/templates/php is a copy of this generator version's: moving the
# pin means re-copying it.
generator=openapitools/openapi-generator-cli:v7.17.0@sha256:868b97eb4e5080d2cdfd5b3eeaa4d52e4bbb7c56f14e234b08b0b0bc4f38a78f
# Writes the changelog of an SDK release from two specs.
oasdiff_image=tufin/oasdiff:v1.33.0@sha256:6263a96dd2ef0726c54e21fea9b8e1607eac4841add0079324b424c1f52b819c
# The oldest PHP the SDK supports (composer.json), for the tests.
php81_image=php:8.1.34-cli@sha256:76e563191d1ade120313a8736df24154d21da5155c0756f147c0b01bd19d9087
composer_image=composer:2.10.3@sha256:b6dcd72ca98fa19d0e5b8476de179859704891fad06dd9e0b96833d4c430a5fc

# An SDK version is a Uru release version: MAJOR.MINOR.PATCH, or a release
# candidate MAJOR.MINOR.PATCH-rc.N.
check_version() {
	printf '%s\n' "$1" | grep -Eq '^[0-9]+\.[0-9]+\.[0-9]+(-rc\.[0-9]+)?$' || {
		echo "version must be MAJOR.MINOR.PATCH or MAJOR.MINOR.PATCH-rc.N, got: $1" >&2
		exit 2
	}
}

# The containers run as the caller with HOME=/tmp, as a CI runner service may
# export no HOME.
run() {
	docker run --rm --user "$(id -u):$(id -g)" -e HOME=/tmp "$@"
}
