# Uru PHP SDK

[![CI](https://github.com/MetalloSystems/uru-sdk-php/actions/workflows/ci.yml/badge.svg)](https://github.com/MetalloSystems/uru-sdk-php/actions/workflows/ci.yml)

Client for the Uru HTTP API: a client generated from its OpenAPI specification, and a small hand-written layer on top of it.

- Each release is built from one Uru release and talks to that release line and its patch releases. Its CHANGELOG entry names the line.
- API versions: `v1` (`/api/v1`). Each API major version has its own namespace, so a later one is added beside it.

## Install

```sh
composer config repositories.uru-sdk vcs https://github.com/MetalloSystems/uru-sdk-php
composer require metallosystems/uru-sdk:X.Y.Z
```

The API client lives in the `Uru\Sdk\V1` namespace.

Replace `X.Y.Z` with a version from this repository's tags. The repository is private, so Composer needs access to it, for example an SSH key (use the `git@github.com:MetalloSystems/uru-sdk-php.git` URL in the `composer config` line) or a GitHub token in `auth.json`.

## Usage

Create a service account in the web UI (Administration, Fleet, Service Accounts) and give it a role. Save its client ID and secret: the secret is shown once.

`Uru::connect` signs in with the client credentials grant and keeps the token fresh: it fetches a new one before it expires and once after a 401. This example is `examples/quickstart.php`. Run it from the project where you ran `composer require`, so `vendor/autoload.php` is found. It creates a VM, waits for the task, reads the VM and deletes it.

```php
<?php

require 'vendor/autoload.php';

use Uru\Sdk\Exception\NotFoundException;
use Uru\Sdk\Uru;
use Uru\Sdk\V1\Api\VmsApi;
use Uru\Sdk\V1\Model\CreateVMRequest;

$uru = Uru::connect(getenv('URU_URL'), getenv('URU_CLIENT_ID'), getenv('URU_CLIENT_SECRET'));
$vms = $uru->api(VmsApi::class);

$ref = $uru->call(fn () => $vms->createVM(new CreateVMRequest(['name' => 'quickstart', 'vcpus' => 1, 'memory_mb' => 512])));
$uru->waitTask($ref);

$vm = $uru->call(fn () => $vms->getVM($ref->getVmId()));
echo $vm->getName(), ' ', $vm->getStatus(), "\n";

$uru->waitTask($uru->call(fn () => $vms->deleteVM($ref->getVmId(), true)));

try {
    $uru->call(fn () => $vms->getVM($ref->getVmId()));
    fwrite(STDERR, "the VM is still there\n");
    exit(1);
} catch (NotFoundException $e) {
    echo "quickstart deleted\n";
}
```

The layer in `Uru\Sdk`:

- `Uru::connect($url, $clientId, $clientSecret)` returns a `Session`.
- `$session->api(VmsApi::class)` builds a generated API class on the session's connection.
- `$session->call(fn () => ...)` runs a call on a generated API class and returns the response's data. A failed response throws an exception.
- `$session->waitTask($task, $timeout = 600, $interval = 1)` waits for a task (its id, a task reference or a task) and returns it. A task that ends with outcome `warning` is a success.
- `$session->paginate(fn (int $limit, int $offset) => ..., $pageSize = 100)` yields every item of `listVMs`, `listNodes` or `listDatastores`, the list calls that take both `limit` and `offset`. It asks again until a page is empty, so a server that clamps the page size loses nothing.

Every exception extends `Uru\Sdk\Exception\UruException`, with `getStatus()`, `getMessage()` and `getBody()`. `UnauthorizedException` (401), `UnlicensedException` (402), `ForbiddenException` (403), `NotFoundException` (404), `ConflictException` (409), `InvalidException` (422) and `LockedException` (423) say what went wrong. Other failures, 400 and 5xx, are a plain `UruException`. `TaskFailedException` has the failed task in `getTask()`. A task still running after its timeout throws a plain `UruException` without a status.

## Generated, not edited

`lib/` is generated from `spec/openapi.json` by `scripts/generate.sh` and is never edited by hand. Everything else here is hand-written. Uru pushes a new spec on each of its releases, and this repository then regenerates, tests, commits and tags its own code. See CONTRIBUTING.md.

Released under the MIT license.
