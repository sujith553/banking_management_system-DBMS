<?php include 'db.php'; 
if(isset($_POST['add'])){
    $conn->query("INSERT INTO Account VALUES ('$_POST[acc]', '$_POST[cust]', '$_POST[type]', '$_POST[bal]')");
    header("location: account.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accounts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <h2>🏦 Global Bank</h2>
        <a href="index.php">📊 Dashboard</a>
        <a href="branch.php">🏢 Branches</a>
        <a href="customer.php">👤 Customers</a>
        <a href="account.php" class="active">💳 Accounts</a>
        <a href="transaction.php">💰 Transactions</a>
        <a href="loan.php">🏦 Loans</a>
    </div>
    <div class="main">
        <h1>💳 Account Management</h1>
        <div class="content-card" style="background: #f0f4ff; border-left: 4px solid #4444ff; margin-bottom: 20px;">
            <h3>📊 Quick Links</h3>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="index.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">📊 Dashboard</a>
                <a href="branch.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">🏢 Branches</a>
                <a href="customer.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">👤 Customers</a>
                <a href="transaction.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">💰 Transactions</a>
                <a href="loan.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">🏦 Loans</a>
            </div>
        </div>
        <div class="content-card">
            <h3>Open New Account</h3>
            <form method="POST">
                <input type="number" name="acc" placeholder="Account Number">
                <select name="cust">
                    <option value="">Select Customer</option>
                    <?php
                    $c = $conn->query("SELECT * FROM Customer");
                    while($r = $c->fetch_assoc()) echo "<option value='{$r['customer_id']}'>{$r['name']}</option>";
                    ?>
                </select>
                <input type="text" name="type" placeholder="Type (e.g. Savings)">
                <input type="number" name="bal" placeholder="Initial Balance">
                <button name="add" class="btn btn-primary">Create</button>
            </form>
        </div>
        <div class="content-card">
            <h2>Active Accounts</h2>
            <table>
                <thead>
                    <tr><th>Acc No</th><th>Customer</th><th>Type</th><th>Balance</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT a.*, c.name FROM Account a JOIN Customer c ON a.customer_id = c.customer_id");
                    while($row = $res->fetch_assoc()){
                        echo "<tr>
                            <td>#{$row['account_no']}</td>
                            <td><strong>{$row['name']}</strong></td>
                            <td>{$row['account_type']}</td>
                            <td style='color: var(--success); font-weight: bold;'>\$".number_format($row['balance'], 2)."</td>
                            <td>
                                <a href='edit.php?type=account&id={$row['account_no']}' class='btn btn-primary' style='padding: 5px 10px; margin-right: 5px;'>Edit</a>
                                <a href='delete.php?type=account&id={$row['account_no']}' class='btn btn-danger' style='padding: 5px 10px;'>Close</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>