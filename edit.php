<?php
include 'db.php';
$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? '';

$error_msg = "";
$success_msg = "";
$data = null;

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])){
    if($type == 'branch'){
        $name = $_POST['name'];
        $location = $_POST['location'];
        $conn->query("UPDATE Branch SET branch_name = '$name', location = '$location' WHERE branch_id = $id");
        $success_msg = "✓ Branch updated successfully!";
    } elseif($type == 'customer'){
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $conn->query("UPDATE Customer SET name = '$name', phone = '$phone' WHERE customer_id = $id");
        $success_msg = "✓ Customer updated successfully!";
    } elseif($type == 'account'){
        $acc_type = $_POST['type'];
        $balance = $_POST['balance'];
        $conn->query("UPDATE Account SET account_type = '$acc_type', balance = '$balance' WHERE account_no = $id");
        $success_msg = "✓ Account updated successfully!";
    } elseif($type == 'loan'){
        $loan_type = $_POST['loan_type'];
        $interest_rate = $_POST['interest_rate'];
        $status = $_POST['status'];
        $outstanding_balance = $_POST['outstanding_balance'];
        $conn->query("UPDATE loans SET LoanType = '$loan_type', InterestRate = '$interest_rate', Status = '$status', OutstandingBalance = '$outstanding_balance' WHERE LoanID = $id");
        $success_msg = "✓ Loan updated successfully!";
    }
    
    if($success_msg){
        $redirect = ($type == 'branch' ? 'branch' : ($type == 'customer' ? 'customer' : ($type == 'account' ? 'account' : 'loan'))) . '.php';
        echo "<script>
            alert('$success_msg');
            window.location.href = '$redirect';
        </script>";
    }
}

// Fetch data to edit
if($type == 'branch' && $id){
    $result = $conn->query("SELECT * FROM Branch WHERE branch_id = $id");
    $data = $result->fetch_assoc();
} elseif($type == 'customer' && $id){
    $result = $conn->query("SELECT * FROM Customer WHERE customer_id = $id");
    $data = $result->fetch_assoc();
} elseif($type == 'account' && $id){
    $result = $conn->query("SELECT * FROM Account WHERE account_no = $id");
    $data = $result->fetch_assoc();
} elseif($type == 'loan' && $id){
    $result = $conn->query("SELECT * FROM loans WHERE LoanID = $id");
    $data = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="sidebar">
        <h2>🏦 Global Bank</h2>
        <a href="index.php">📊 Dashboard</a>
        <a href="branch.php">🏢 Branches</a>
        <a href="customer.php">👤 Customers</a>
        <a href="account.php">💳 Accounts</a>
        <a href="transaction.php">💰 Transactions</a>
        <a href="loan.php">🏦 Loans</a>
    </div>
    <div class="main">
        <div class="content-card">
            <h2>✏️ Edit Record</h2>
            
            <?php if(!$data): ?>
                <div style="background: #ffe0e0; border-left: 4px solid #ff4444; padding: 12px; border-radius: 4px;">
                    ❌ Record not found!
                </div>
                <br>
                <a href="<?php echo $type . '.php'; ?>" class="btn btn-primary">Back</a>
            <?php else: ?>
                <form method="POST">
                    <?php if($type == 'branch'): ?>
                        <input type="hidden" name="id" value="<?php echo $data['branch_id']; ?>">
                        <div style="margin-bottom: 15px;">
                            <label>Branch ID:</label>
                            <input type="number" value="<?php echo $data['branch_id']; ?>" disabled style="background: #f0f0f0; cursor: not-allowed;">
                        </div>
                        <input type="text" name="name" placeholder="Branch Name" value="<?php echo $data['branch_name']; ?>" required>
                        <input type="text" name="location" placeholder="Location" value="<?php echo $data['location']; ?>" required>
                    <?php elseif($type == 'customer'): ?>
                        <input type="hidden" name="id" value="<?php echo $data['customer_id']; ?>">
                        <div style="margin-bottom: 15px;">
                            <label>Customer ID:</label>
                            <input type="number" value="<?php echo $data['customer_id']; ?>" disabled style="background: #f0f0f0; cursor: not-allowed;">
                        </div>
                        <input type="text" name="name" placeholder="Full Name" value="<?php echo $data['name']; ?>" required>
                        <input type="text" name="phone" placeholder="Phone Number" value="<?php echo $data['phone']; ?>" required>
                    <?php elseif($type == 'account'): ?>
                        <input type="hidden" name="id" value="<?php echo $data['account_no']; ?>">
                        <div style="margin-bottom: 15px;">
                            <label>Account Number:</label>
                            <input type="number" value="<?php echo $data['account_no']; ?>" disabled style="background: #f0f0f0; cursor: not-allowed;">
                        </div>
                        <input type="text" name="type" placeholder="Account Type (e.g. Savings)" value="<?php echo $data['account_type']; ?>" required>
                        <input type="number" step="0.01" name="balance" placeholder="Balance" value="<?php echo $data['balance']; ?>" required>
                    <?php elseif($type == 'loan'): ?>
                        <input type="hidden" name="id" value="<?php echo $data['LoanID']; ?>">
                        <div style="margin-bottom: 15px;">
                            <label>Loan ID:</label>
                            <input type="number" value="<?php echo $data['LoanID']; ?>" disabled style="background: #f0f0f0; cursor: not-allowed;">
                        </div>
                        <input type="text" name="loan_type" placeholder="Loan Type" value="<?php echo $data['LoanType']; ?>" required>
                        <input type="number" step="0.01" name="interest_rate" placeholder="Interest Rate (%)" value="<?php echo $data['InterestRate']; ?>" required>
                        <select name="status" required>
                            <option value="Pending" <?php echo ($data['Status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="Active" <?php echo ($data['Status'] == 'Active') ? 'selected' : ''; ?>>Active</option>
                            <option value="Closed" <?php echo ($data['Status'] == 'Closed') ? 'selected' : ''; ?>>Closed</option>
                        </select>
                        <input type="number" step="0.01" name="outstanding_balance" placeholder="Outstanding Balance" value="<?php echo $data['OutstandingBalance']; ?>" required>
                    <?php endif; ?>
                    
                    <div style="display: flex; gap: 10px; margin-top: 20px;">
                        <button name="update" class="btn btn-primary">Update Record</button>
                        <a href="<?php echo $type . '.php'; ?>" class="btn btn-danger" style="padding: 10px 20px; text-align: center;">Cancel</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
