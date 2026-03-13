<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$accounts_file = __DIR__ . '/data/accounts.json';
$accounts_data = json_decode(file_get_contents($accounts_file), true);

$user_accounts = array_filter($accounts_data, function($acc) {
    return in_array($acc['id'], $_SESSION['accounts']);
});

$transactions_file = __DIR__ . '/data/transactions.json';
$transactions_data = json_decode(file_get_contents($transactions_file), true);

$user_transactions = array_filter($transactions_data, function($txn) {
    return in_array($txn['from_account'], $_SESSION['accounts']) ||
           in_array($txn['to_account'], $_SESSION['accounts']);
});

usort($user_transactions, function($a, $b) {
    return strtotime($b['timestamp']) - strtotime($a['timestamp']);
});

$recent_transactions = array_slice($user_transactions, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Chase</title>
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
            <h1 class="page-title">Welcome, <?php echo htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]); ?></h1>

            <div class="dashboard-grid">
                <?php foreach ($user_accounts as $account): ?>
                    <div class="card account-card" onclick="viewAccount('<?php echo htmlspecialchars($account['id']); ?>')">
                        <div class="account-card-content">
                            <div class="account-type"><?php echo htmlspecialchars($account['type']); ?></div>
                            <div class="account-number"><?php echo htmlspecialchars($account['account_number']); ?></div>
                            <div class="account-balance">$<?php echo number_format($account['balance'], 2); ?></div>
                            <div class="account-label"><?php echo htmlspecialchars($account['name']); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="card transactions-section">
                <div class="transactions-header">
                    <h3>Recent Activity</h3>
                    <a href="transactions.php" style="color: var(--primary-blue); text-decoration: none; font-size: 14px;">View All</a>
                </div>

                <?php if (empty($recent_transactions)): ?>
                    <p style="color: var(--text-gray); padding: 20px 0;">No transactions yet</p>
                <?php else: ?>
                    <ul class="transaction-list">
                        <?php foreach ($recent_transactions as $txn): ?>
                            <li class="transaction-item">
                                <div class="transaction-details">
                                    <div class="transaction-description"><?php echo htmlspecialchars($txn['description']); ?></div>
                                    <div class="transaction-date"><?php echo date('M d, Y', strtotime($txn['timestamp'])); ?></div>
                                </div>
                                <div class="transaction-amount <?php echo ($txn['type'] === 'deposit' || $txn['to_account'] && in_array($txn['to_account'], $_SESSION['accounts'])) ? 'credit' : 'debit'; ?>">
                                    <?php
                                    if ($txn['type'] === 'deposit' || ($txn['to_account'] && in_array($txn['to_account'], $_SESSION['accounts']))) {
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

    <script>
        function viewAccount(accountId) {
            window.location.href = 'account.php?id=' + encodeURIComponent(accountId);
        }
    </script>
</body>
</html>
