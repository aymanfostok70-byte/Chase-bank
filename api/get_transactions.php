<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$transactions_file = __DIR__ . '/../data/transactions.json';
$transactions_data = json_decode(file_get_contents($transactions_file), true);

$user_transactions = array_filter($transactions_data, function($txn) {
    return in_array($txn['from_account'], $_SESSION['accounts']) ||
           in_array($txn['to_account'], $_SESSION['accounts']);
});

$sorted = usort($user_transactions, function($a, $b) {
    return strtotime($b['timestamp']) - strtotime($a['timestamp']);
});

header('Content-Type: application/json');
echo json_encode(array_values($user_transactions));
