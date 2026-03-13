<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$from_account = $input['from_account'] ?? null;
$to_account = $input['to_account'] ?? null;
$amount = floatval($input['amount'] ?? 0);

if (!$from_account || !$to_account || $amount <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid transfer details']);
    exit;
}

if (!in_array($from_account, $_SESSION['accounts'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Access denied']);
    exit;
}

$accounts_file = __DIR__ . '/../data/accounts.json';
$accounts_data = json_decode(file_get_contents($accounts_file), true);

$from_idx = null;
$to_idx = null;

foreach ($accounts_data as $idx => $acc) {
    if ($acc['id'] === $from_account) $from_idx = $idx;
    if ($acc['id'] === $to_account) $to_idx = $idx;
}

if ($from_idx === null || $to_idx === null) {
    http_response_code(400);
    echo json_encode(['error' => 'Account not found']);
    exit;
}

if ($accounts_data[$from_idx]['balance'] < $amount) {
    http_response_code(400);
    echo json_encode(['error' => 'Insufficient funds']);
    exit;
}

$accounts_data[$from_idx]['balance'] -= $amount;
$accounts_data[$to_idx]['balance'] += $amount;

file_put_contents($accounts_file, json_encode($accounts_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

$transactions_file = __DIR__ . '/../data/transactions.json';
$transactions_data = json_decode(file_get_contents($transactions_file), true);

$new_transaction = [
    'id' => 'txn_' . uniqid(),
    'from_account' => $from_account,
    'to_account' => $to_account,
    'amount' => $amount,
    'type' => 'transfer',
    'description' => 'Transfer to ' . $accounts_data[$to_idx]['name'],
    'timestamp' => date('c'),
    'status' => 'completed'
];

$transactions_data[] = $new_transaction;
file_put_contents($transactions_file, json_encode($transactions_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'transaction' => $new_transaction,
    'new_balance' => $accounts_data[$from_idx]['balance']
]);
