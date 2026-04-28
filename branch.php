<?php include 'db.php'; 
if(isset($_POST['add'])){
    $conn->query("INSERT INTO Branch VALUES ('$_POST[id]', '$_POST[name]', '$_POST[loc]')");
    header("location: branch.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Branches</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <h2>🏦 Global Bank</h2>
        <a href="index.php">📊 Dashboard</a>
        <a href="branch.php" class="active">🏢 Branches</a>
        <a href="customer.php">👤 Customers</a>
        <a href="account.php">💳 Accounts</a>
        <a href="transaction.php">💰 Transactions</a>
        <a href="loan.php">🏦 Loans</a>
    </div>
    <div class="main">
        <h1>🏢 Branch Registry</h1>
        <div class="content-card" style="background: #f0f4ff; border-left: 4px solid #4444ff; margin-bottom: 20px;">
            <h3>📊 Quick Links</h3>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="index.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">📊 Dashboard</a>
                <a href="customer.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">👤 Customers</a>
                <a href="account.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">💳 Accounts</a>
                <a href="transaction.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">💰 Transactions</a>
                <a href="loan.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">🏦 Loans</a>
            </div>
        </div>
        <div class="content-card">
            <h3>Register New Branch</h3>
            <form method="POST" style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                <input type="number" name="id" placeholder="ID" required>
                <input type="text" name="name" placeholder="Name" required>
                <input type="text" name="loc" placeholder="Location" required>
                <button name="add" class="btn btn-primary">Save Branch</button>
            </form>
        </div>
        <div class="content-card">
            <h2>All Branches</h2>
            <table>
                <thead>
                    <tr><th>ID</th><th>Branch Name</th><th>Location</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM Branch");
                    while($row = $res->fetch_assoc()){
                        echo "<tr>
                            <td>{$row['branch_id']}</td>
                            <td><strong>{$row['branch_name']}</strong></td>
                            <td>{$row['location']}</td>
                            <td>
                                <a href='edit.php?type=branch&id={$row['branch_id']}' class='btn btn-primary' style='padding: 5px 10px; margin-right: 5px;'>Edit</a>
                                <a href='delete.php?type=branch&id={$row['branch_id']}' class='btn btn-danger' style='padding: 5px 10px;'>Delete</a>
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