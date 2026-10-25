<?php

// Router script for PHP's built-in server: just enough of a control plane for examples/quickstart.php.

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$route = $_SERVER['REQUEST_METHOD'] . ' ' . $path;
$deleted = sys_get_temp_dir() . '/fake-uru-deleted-' . $_SERVER['SERVER_PORT'];
header('Content-Type: application/json');

$answers = [
    'POST /oauth2/token' => [200, ['access_token' => 'tok', 'token_type' => 'Bearer', 'expires_in' => 3600]],
    'POST /api/v1/vms' => [202, ['data' => ['task_id' => 't1', 'vm_id' => 'vm1']]],
    'GET /api/v1/tasks/t1' => [200, ['data' => ['id' => 't1', 'status' => 'done', 'outcome' => 'ok']]],
    'GET /api/v1/vms/vm1' => file_exists($deleted)
        ? [404, ['error' => 'vm not found']]
        : [200, ['data' => ['uuid' => 'vm1', 'name' => 'quickstart', 'status' => 'stopped']]],
    'DELETE /api/v1/vms/vm1' => [202, ['data' => ['task_id' => 't2', 'vm_id' => 'vm1']]],
    'GET /api/v1/tasks/t2' => [200, ['data' => ['id' => 't2', 'status' => 'done', 'outcome' => 'ok']]],
];
if ($route === 'DELETE /api/v1/vms/vm1') {
    touch($deleted);
}
[$status, $body] = $answers[$route] ?? [404, ['error' => "no route $route"]];
http_response_code($status);
echo json_encode($body);
