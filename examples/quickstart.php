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
