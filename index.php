<?php include 'db.php'; 

// Fetch total branches
$branch_result = $conn->query("SELECT COUNT(*) as total FROM Branch");
$branch_count = $branch_result->fetch_assoc()['total'];

// Fetch total active customers
$customer_result = $conn->query("SELECT COUNT(*) as total FROM Customer");
$customer_count = $customer_result->fetch_assoc()['total'];

// Fetch daily transactions (today)
$today = date('Y-m-d');
$transaction_result = $conn->query("SELECT COUNT(*) as total FROM Transaction WHERE transaction_date = '$today'");
$transaction_count = $transaction_result->fetch_assoc()['total'];

// Fetch total accounts
$account_result = $conn->query("SELECT COUNT(*) as total FROM Account");
$account_count = $account_result->fetch_assoc()['total'];

// Fetch active accounts (accounts with balance > 0)
$active_account_result = $conn->query("SELECT COUNT(*) as total FROM Account WHERE balance > 0");
$active_account_count = $active_account_result->fetch_assoc()['total'];

// Fetch total account balance
$balance_result = $conn->query("SELECT SUM(balance) as total_balance FROM Account");
$total_balance = $balance_result->fetch_assoc()['total_balance'] ?? 0;

// Fetch total loans
$loan_count = 0;
$total_loan_amount = 0;
$loan_result = $conn->query("SELECT COUNT(*) as total FROM loans");
if($loan_result){
    $loan_count = $loan_result->fetch_assoc()['total'];
}

$loan_amount_result = $conn->query("SELECT SUM(LoanAmount) as total_amount FROM loans");
if($loan_amount_result){
    $total_loan_amount = $loan_amount_result->fetch_assoc()['total_amount'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Management | Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <h2>🏦 Global Bank</h2>
        <a href="index.php" class="active">📊 Dashboard</a>
        <a href="branch.php">🏢 Branches</a>
        <a href="customer.php">👤 Customers</a>
        <a href="account.php">💳 Accounts</a>
        <a href="transaction.php">💰 Transactions</a>
        <a href="loan.php">🏦 Loans</a>
    </div>
    <div class="main">
        <div class="header-bar">
            <h1>System Overview</h1>
            <span style="color: var(--success); font-weight: bold;">● System Online</span>
        </div>
        <?php 
        // Check if loans table exists
        $table_check = $conn->query("SHOW TABLES LIKE 'loans'");
        if($table_check->num_rows == 0) {
            echo "<div style='background: #fff3cd; border-left: 4px solid #ffc107; padding: 12px; margin-bottom: 15px; border-radius: 4px;'>
                ⚠️ Database setup required. <a href=\"setup.php\" style=\"color: #ff6b00; font-weight: bold; text-decoration: underline;\">Click here to initialize all tables</a>
            </div>";
        }
        ?>
        <div class="stats-grid">
            <div class="stat-card" style="border-top: 4px solid #3498db;"><h3>Total Branches</h3><p style="font-size: 2rem; margin: 0; color: #3498db;"><?php echo $branch_count; ?></p></div>
            <div class="stat-card" style="border-top: 4px solid #e74c3c;"><h3>Active Customers</h3><p style="font-size: 2rem; margin: 0; color: #e74c3c;"><?php echo number_format($customer_count); ?></p></div>
            <div class="stat-card" style="border-top: 4px solid #f39c12;"><h3>Daily Transactions</h3><p style="font-size: 2rem; margin: 0; color: #f39c12;"><?php echo $transaction_count; ?></p></div>
            <div class="stat-card" style="border-top: 4px solid #9b59b6;"><h3>Total Accounts</h3><p style="font-size: 2rem; margin: 0; color: #9b59b6;"><?php echo $account_count; ?></p></div>
            <div class="stat-card" style="border-top: 4px solid #1abc9c;"><h3>Active Accounts</h3><p style="font-size: 2rem; margin: 0; color: #1abc9c;"><?php echo $active_account_count; ?></p></div>
            <div class="stat-card" style="border-top: 4px solid #ff6b6b;"><h3>Total Loans</h3><p style="font-size: 2rem; margin: 0; color: #ff6b6b;"><?php echo $loan_count; ?></p></div>
            <div class="stat-card" style="border-top: 4px solid #27ae60;"><h3>Total Balance</h3><p style="font-size: 2rem; margin: 0; color: #27ae60;">$<?php echo number_format($total_balance, 2); ?></p></div>
            <div class="stat-card"><h3>Loan Portfolio</h3><p style="font-size: 2rem; margin: 0; color: #ff6b6b;">$<?php echo number_format($total_loan_amount, 2); ?></p></div>
        </div>
        <div class="content-card">
            <h3>Admin Status</h3>
            <p>Welcome to the Core Banking Terminal. Use the sidebar to manage database records.</p>
        </div>
        <div class="content-card">
            <h2>📋 Quick Data Access</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px;">
                <a href="branch.php" class="btn btn-primary" style="text-align: center; padding: 10px;">View All Branches</a>
                <a href="customer.php" class="btn btn-primary" style="text-align: center; padding: 10px;">View All Customers</a>
                <a href="loan.php" class="btn btn-primary" style="text-align: center; padding: 10px;">View All Loans</a>
                <a href="account.php" class="btn btn-primary" style="text-align: center; padding: 10px;">View All Accounts</a>
                <a href="transaction.php" class="btn btn-primary" style="text-align: center; padding: 10px;">View All Transactions</a>
            </div>
        </div>
    </div>
</body>
</html>