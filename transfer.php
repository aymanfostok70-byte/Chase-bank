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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transfer Money - Chase</title>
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
                <li><a href="dashboard.php">Accounts</a></li>
                <li><a href="transfer.php" class="active">Transfer Money</a></li>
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
            <h1 class="page-title">Transfer Money</h1>

            <div class="card">
                <form id="transferForm" class="form-container">
                    <div id="successMessage" class="success-message" style="display: none;">
                        Transfer completed successfully!
                    </div>

                    <div id="errorMessage" style="display: none;" class="error-message"></div>

                    <div class="form-group">
                        <label for="fromAccount">From Account</label>
                        <select id="fromAccount" name="from_account" required>
                            <option value="">Select an account</option>
                            <?php foreach ($user_accounts as $acc): ?>
                                <option value="<?php echo htmlspecialchars($acc['id']); ?>">
                                    <?php echo htmlspecialchars($acc['name']); ?> - Balance: $<?php echo number_format($acc['balance'], 2); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="toAccount">To Account</label>
                        <select id="toAccount" name="to_account" required>
                            <option value="">Select an account</option>
                            <?php foreach ($user_accounts as $acc): ?>
                                <option value="<?php echo htmlspecialchars($acc['id']); ?>">
                                    <?php echo htmlspecialchars($acc['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="amount">Amount</label>
                        <input type="number" id="amount" name="amount" placeholder="0.00" step="0.01" min="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="memo">Memo (optional)</label>
                        <textarea id="memo" name="memo" rows="3" placeholder="Add a note..."></textarea>
                    </div>

                    <div class="btn-group">
                        <button type="reset" class="btn-secondary">Clear</button>
                        <button type="submit" class="btn-primary" style="flex: 1;">Transfer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('transferForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const fromAccount = document.getElementById('fromAccount').value;
            const toAccount = document.getElementById('toAccount').value;
            const amount = parseFloat(document.getElementById('amount').value);

            document.getElementById('successMessage').style.display = 'none';
            document.getElementById('errorMessage').style.display = 'none';

            if (fromAccount === toAccount) {
                document.getElementById('errorMessage').textContent = 'From and To accounts must be different';
                document.getElementById('errorMessage').style.display = 'block';
                return;
            }

            if (amount <= 0) {
                document.getElementById('errorMessage').textContent = 'Amount must be greater than 0';
                document.getElementById('errorMessage').style.display = 'block';
                return;
            }

            try {
                const response = await fetch('api/transfer.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        from_account: fromAccount,
                        to_account: toAccount,
                        amount: amount
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    document.getElementById('successMessage').style.display = 'block';
                    document.getElementById('transferForm').reset();
                    setTimeout(() => {
                        window.location.href = 'dashboard.php';
                    }, 1500);
                } else {
                    document.getElementById('errorMessage').textContent = data.error || 'Transfer failed';
                    document.getElementById('errorMessage').style.display = 'block';
                }
            } catch (error) {
                document.getElementById('errorMessage').textContent = 'An error occurred. Please try again.';
                document.getElementById('errorMessage').style.display = 'block';
            }
        });
    </script>
</body>
</html>
