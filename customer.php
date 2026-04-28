<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <h2>🏦 Global Bank</h2>
        <a href="index.php">📊 Dashboard</a>
        <a href="branch.php">🏢 Branches</a>
        <a href="customer.php" class="active">👤 Customers</a>
        <a href="account.php">💳 Accounts</a>
        <a href="transaction.php">💰 Transactions</a>
        <a href="loan.php">🏦 Loans</a>
    </div>
    <div class="main">
        <div class="content-card" style="background: #f0f4ff; border-left: 4px solid #4444ff; margin-bottom: 20px;">
            <h3>📊 Quick Links</h3>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="index.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">📊 Dashboard</a>
                <a href="branch.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">🏢 Branches</a>
                <a href="account.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">💳 Accounts</a>
                <a href="transaction.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">💰 Transactions</a>
                <a href="loan.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">🏦 Loans</a>
            </div>
        </div>
        <div class="content-card">
            <h2>👤 Add New Customer</h2>
            <form method="POST">
                <input type="number" name="id" placeholder="Customer ID" required>
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="text" name="phone" placeholder="Phone Number" required>
                <button name="add" class="btn btn-primary">Add Customer</button>
            </form>
            <?php
            if(isset($_POST['add'])){
                $conn->query("INSERT INTO Customer (customer_id, name, phone) VALUES ('$_POST[id]', '$_POST[name]', '$_POST[phone]')");
                echo "<script>window.location.href='customer.php';</script>";
            }
            ?>
        </div>

        <div class="content-card">
            <h2>Customer List</h2>
            <table>
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Phone</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php
                $res = $conn->query("SELECT * FROM Customer");
                while($row = $res->fetch_assoc()){
                    echo "<tr>
                        <td>{$row['customer_id']}</td>
                        <td><b>{$row['name']}</b></td>
                        <td>{$row['phone']}</td>
                        <td>
                            <a href='edit.php?type=customer&id={$row['customer_id']}' class='btn btn-primary' style='padding: 5px 10px; margin-right: 5px;'>Edit</a>
                            <a href='delete.php?type=customer&id={$row['customer_id']}' class='btn-del' style='padding: 5px 10px;'>Delete</a>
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