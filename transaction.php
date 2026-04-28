<?php include 'db.php'; 

$error_msg = "";
$success_msg = "";

if(isset($_POST['add'])){
    // Get next transaction ID automatically
    $id_result = $conn->query("SELECT MAX(transaction_id) as max_id FROM Transaction");
    $id_row = $id_result->fetch_assoc();
    $txn_id = ($id_row['max_id'] ?? 0) + 1;
    
    $acc_no = $_POST['acc'];
    $txn_type = $_POST['type'];
    $amount = $_POST['amt'];
    $date = date('Y-m-d');
    
    // Check if account exists
    $account_check = $conn->query("SELECT * FROM Account WHERE account_no = '$acc_no'");
    
    if($account_check->num_rows == 0){
        $error_msg = "❌ Error: Account number does not exist!";
    } else {
        $account = $account_check->fetch_assoc();
        $current_balance = $account['balance'];
        
        // Check if withdrawal amount is available
        if($txn_type == "Withdraw" && $amount > $current_balance){
            $error_msg = "❌ Error: Insufficient balance! Available: $" . number_format($current_balance, 2);
        } else {
            // Calculate new balance
            $new_balance = ($txn_type == "Deposit") ? $current_balance + $amount : $current_balance - $amount;
            
            // Insert transaction
            $conn->query("INSERT INTO Transaction VALUES ('$txn_id', '$acc_no', '$txn_type', '$amount', '$date')");
            
            // Update account balance
            $conn->query("UPDATE Account SET balance = '$new_balance' WHERE account_no = '$acc_no'");
            
            $success_msg = "✓ Transaction ID #$txn_id processed successfully! New balance: $" . number_format($new_balance, 2);
        }
    }
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transactions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <h2>🏦 Global Bank</h2>
        <a href="index.php">📊 Dashboard</a>
        <a href="branch.php">🏢 Branches</a>
        <a href="customer.php">👤 Customers</a>
        <a href="account.php">💳 Accounts</a>
        <a href="transaction.php" class="active">💰 Transactions</a>
        <a href="loan.php">🏦 Loans</a>
    </div>
    <div class="main">
        <div class="content-card" style="background: #f0f4ff; border-left: 4px solid #4444ff; margin-bottom: 20px;">
            <h3>📊 Quick Links</h3>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="index.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">📊 Dashboard</a>
                <a href="branch.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">🏢 Branches</a>
                <a href="customer.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">👤 Customers</a>
                <a href="account.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">💳 Accounts</a>
                <a href="loan.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">🏦 Loans</a>
            </div>
        </div>
        <div class="content-card">
            <h2>💰 Process New Transaction</h2>
            
            <?php if($error_msg): ?>
                <div style="background: #ffe0e0; border-left: 4px solid #ff4444; padding: 12px; margin-bottom: 15px; border-radius: 4px;">
                    <?php echo $error_msg; ?>
                </div>
            <?php endif; ?>
            
            <?php if($success_msg): ?>
                <div style="background: #e0ffe0; border-left: 4px solid #44ff44; padding: 12px; margin-bottom: 15px; border-radius: 4px;">
                    <?php echo $success_msg; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <input type="number" name="acc" placeholder="Account Number" required>
                <select name="type" required>
                    <option value="">Select Type</option>
                    <option value="Deposit">Deposit</option>
                    <option value="Withdraw">Withdraw</option>
                </select>
                <input type="number" step="0.01" name="amt" placeholder="Amount" required>
                <button name="add" class="btn btn-primary">Complete Transaction</button>
            </form>
        </div>

        <div class="content-card">
            <h2>Transaction History</h2>
            <table>
                <thead>
                    <tr><th>TXN ID</th><th>Account</th><th>Type</th><th>Amount</th><th>Date</th></tr>
                </thead>
                <tbody>
            <?php
            $res = $conn->query("SELECT * FROM Transaction ORDER BY transaction_date DESC");
            while($row = $res->fetch_assoc()){
                $color = ($row['transaction_type'] == 'Deposit') ? 'var(--success)' : 'var(--danger)';
                echo "<tr>
                    <td>#{$row['transaction_id']}</td>
                    <td>{$row['account_no']}</td>
                    <td style='color: $color; font-weight:bold;'>{$row['transaction_type']}</td>
                    <td>$ " . number_format($row['amount'], 2) . "</td>
                    <td>{$row['transaction_date']}</td>
                </tr>";
            }
            ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>