<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$account_id = $_GET['id'] ?? null;

if (!$account_id || !in_array($account_id, $_SESSION['accounts'])) {
    header('Location: dashboard.php');
    exit;
}

$accounts_file = __DIR__ . '/data/accounts.json';
$accounts_data = json_decode(file_get_contents($accounts_file), true);

$account = null;
foreach ($accounts_data as $acc) {
    if ($acc['id'] === $account_id) {
        $account = $acc;
        break;
    }
}

if (!$account) {
    header('Location: dashboard.php');
    exit;
}

$transactions_file = __DIR__ . '/data/transactions.json';
$transactions_data = json_decode(file_get_contents($transactions_file), true);

$account_transactions = array_filter($transactions_data, function($txn) use ($account_id) {
    return $txn['from_account'] === $account_id || $txn['to_account'] === $account_id;
});

usort($account_transactions, function($a, $b) {
    return strtotime($b['timestamp']) - strtotime($a['timestamp']);
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($account['name']); ?> - Chase</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-content">
            <a href="dashboard.php" class="navbar-logo">
                <svg viewBox="0 0 40 40" width="32" height="32">
                    <rect x="5" y="5" width="12" height="12" fill="white"/>
                    <rect x="23" y="5" width="12" height="12" fill="white"/>
                    <rect x="5" y="23" width="12" height="12" fill="white"/>
                    <rect x="23" y="23" width="12" height="12" fill="white"/>
                </svg>
                <span>Chase</span>
            </a>

            <ul class="navbar-menu">
                <li><a href="dashboard.php" class="active">Accounts</a></li>
                <li><a href="transfer.php">Transfer Money</a></li>
                <li><a href="transactions.php">Transactions</a></li>
            </ul>

            <div class="user-section">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="api/logout.php" class="btn-logout">Sign Out</a>
            </div>
        </div>
    </nav>

    <div class="app-container">
        <div class="main-content">
            <a href="dashboard.php" style="color: var(--primary-blue); text-decoration: none; font-size: 14px; margin-bottom: 16px; display: inline-block;">← Back to Dashboard</a>

            <h1 class="page-title"><?php echo htmlspecialchars($account['name']); ?></h1>

            <div class="card account-card" style="margin-bottom: 30px;">
                <div class="account-card-content">
                    <div class="account-type"><?php echo htmlspecialchars($account['type']); ?> Account</div>
                    <div class="account-number"><?php echo htmlspecialchars($account['account_number']); ?></div>
                    <div class="account-balance">$<?php echo number_format($account['balance'], 2); ?></div>
                    <div class="account-label">Available Balance</div>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom: 20px; font-size: 16px;">Account Details</h3>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 24px;">
                    <div>
                        <div style="font-size: 12px; color: var(--text-gray); margin-bottom: 4px;">Account Number</div>
                        <div style="font-size: 14px; font-weight: 600;"><?php echo htmlspecialchars($account['account_number']); ?></div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: var(--text-gray); margin-bottom: 4px;">Routing Number</div>
                        <div style="font-size: 14px; font-weight: 600;"><?php echo htmlspecialchars($account['routing_number']); ?></div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: var(--text-gray); margin-bottom: 4px;">Account Type</div>
                        <div style="font-size: 14px; font-weight: 600;"><?php echo htmlspecialchars($account['type']); ?></div>
                    </div>
                    <div>
                        <div style="font-size: 12px; color: var(--text-gray); margin-bottom: 4px;">Current Balance</div>
                        <div style="font-size: 14px; font-weight: 600;">$<?php echo number_format($account['balance'], 2); ?></div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom: 20px; font-size: 16px;">Account Activity</h3>

                <?php if (empty($account_transactions)): ?>
                    <p style="color: var(--text-gray); padding: 40px 20px; text-align: center;">No transactions for this account</p>
                <?php else: ?>
                    <ul class="transaction-list">
                        <?php foreach ($account_transactions as $txn): ?>
                            <li class="transaction-item">
                                <div class="transaction-details">
                                    <div class="transaction-description"><?php echo htmlspecialchars($txn['description']); ?></div>
                                    <div class="transaction-date"><?php echo date('F d, Y • g:i A', strtotime($txn['timestamp'])); ?></div>
                                </div>
                                <div class="transaction-amount <?php echo ($txn['type'] === 'deposit' || ($txn['to_account'] === $account_id)) ? 'credit' : 'debit'; ?>">
                                    <?php
                                    if ($txn['type'] === 'deposit' || $txn['to_account'] === $account_id) {
                                        echo '+';
                                    } else {
                                        echo '-';
                                    }
                                    ?>$<?php echo number_format($txn['amount'], 2); ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
