<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$accounts_file = __DIR__ . '/../data/accounts.json';
$accounts_data = json_decode(file_get_contents($accounts_file), true);

$user_accounts = array_filter($accounts_data, function($acc) {
    return in_array($acc['id'], $_SESSION['accounts']);
});

header('Content-Type: application/json');
echo json_encode(array_values($user_accounts));
