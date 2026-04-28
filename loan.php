<?php include 'db.php'; 

$error_msg = "";
$success_msg = "";

// Handle new loan creation
if(isset($_POST['add_loan'])){
    $cust_id = $_POST['cust_id'];
    $branch_id = $_POST['branch_id'];
    $loan_type = $_POST['loan_type'];
    $loan_amount = $_POST['loan_amount'];
    $interest_rate = $_POST['interest_rate'];
    $tenure = $_POST['tenure'];
    $start_date = $_POST['start_date'];
    
    // Calculate end date
    $end_date = date('Y-m-d', strtotime("+$tenure months", strtotime($start_date)));
    
    // Check if customer exists
    $cust_check = $conn->query("SELECT * FROM Customer WHERE customer_id = '$cust_id'");
    if($cust_check->num_rows == 0){
        $error_msg = "❌ Error: Customer does not exist!";
    } else {
        $insert = $conn->query("INSERT INTO loans (CustomerID, BranchID, LoanType, LoanAmount, InterestRate, TenureMonths, StartDate, EndDate, Status, OutstandingBalance) 
                                VALUES ('$cust_id', '$branch_id', '$loan_type', '$loan_amount', '$interest_rate', '$tenure', '$start_date', '$end_date', 'Pending', '$loan_amount')");
        
        if($insert){
            $success_msg = "✓ Loan created successfully! Loan ID: " . $conn->insert_id;
        } else {
            if(strpos($conn->error, 'doesn\'t exist') !== false || strpos($conn->error, 'no such table') !== false){
                $error_msg = "❌ Database not initialized. <a href='setup.php' style='color: #ff4444; text-decoration: underline;'>Click here to initialize database</a>";
            } else {
                $error_msg = "❌ Error: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Management</title>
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
        <a href="loan.php" class="active">🏦 Loans</a>
    </div>
    <div class="main">
        <h1>🏦 Loan Management</h1>
        <div class="content-card" style="background: #f0f4ff; border-left: 4px solid #4444ff; margin-bottom: 20px;">
            <h3>📊 Quick Links</h3>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="index.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">📊 Dashboard</a>
                <a href="branch.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">🏢 Branches</a>
                <a href="customer.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">👤 Customers</a>
                <a href="account.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">💳 Accounts</a>
                <a href="transaction.php" class="btn btn-primary" style="padding: 8px 12px; font-size: 0.9rem;">💰 Transactions</a>
            </div>
        </div>

        <div class="content-card">
            <h2>➕ Create New Loan</h2>
            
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
                <select name="cust_id" required>
                    <option value="">Select Customer</option>
                    <?php
                    $customers = $conn->query("SELECT * FROM Customer");
                    while($cust = $customers->fetch_assoc()){
                        echo "<option value='{$cust['customer_id']}'>{$cust['customer_id']} - {$cust['name']}</option>";
                    }
                    ?>
                </select>
                <select name="branch_id">
                    <option value="">Select Branch (Optional)</option>
                    <?php
                    $branches = $conn->query("SELECT * FROM Branch");
                    while($branch = $branches->fetch_assoc()){
                        echo "<option value='{$branch['branch_id']}'>{$branch['branch_id']} - {$branch['branch_name']}</option>";
                    }
                    ?>
                </select>
                <select name="loan_type" required>
                    <option value="">Select Loan Type</option>
                    <option value="Home Loan">Home Loan</option>
                    <option value="Personal Loan">Personal Loan</option>
                    <option value="Auto Loan">Auto Loan</option>
                    <option value="Business Loan">Business Loan</option>
                    <option value="Education Loan">Education Loan</option>
                </select>
                <input type="number" step="0.01" name="loan_amount" placeholder="Loan Amount" required>
                <input type="number" step="0.01" name="interest_rate" placeholder="Interest Rate (%)" required>
                <input type="number" name="tenure" placeholder="Tenure (Months)" required>
                <input type="date" name="start_date" required>
                <button name="add_loan" class="btn btn-primary">Create Loan</button>
            </form>
        </div>

        <div class="content-card">
            <h2>📋 All Loans</h2>
            <table>
                <thead>
                    <tr>
                        <th>Loan ID</th>
                        <th>Customer</th>
                        <th>Loan Type</th>
                        <th>Loan Amount</th>
                        <th>Interest Rate</th>
                        <th>Tenure (Months)</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Outstanding Balance</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $loans = $conn->query("SELECT l.*, c.name FROM loans l JOIN Customer c ON l.CustomerID = c.customer_id ORDER BY l.LoanID DESC");
                    if($loans && $loans->num_rows > 0){
                        while($loan = $loans->fetch_assoc()){
                            $status_color = ($loan['Status'] == 'Active') ? '#28a745' : ($loan['Status'] == 'Closed' ? '#6c757d' : '#ffc107');
                            echo "<tr>
                                <td><strong>#{$loan['LoanID']}</strong></td>
                                <td>{$loan['name']}</td>
                                <td>{$loan['LoanType']}</td>
                                <td>\$".number_format($loan['LoanAmount'], 2)."</td>
                                <td>{$loan['InterestRate']}%</td>
                                <td>{$loan['TenureMonths']}</td>
                                <td>{$loan['StartDate']}</td>
                                <td>{$loan['EndDate']}</td>
                                <td style='color: $status_color; font-weight: bold;'>{$loan['Status']}</td>
                                <td style='color: var(--success); font-weight: bold;'>\$".number_format($loan['OutstandingBalance'], 2)."</td>
                                <td>
                                    <a href='edit.php?type=loan&id={$loan['LoanID']}' class='btn btn-primary' style='padding: 5px 10px; margin-right: 5px;'>Edit</a>
                                    <a href='delete.php?type=loan&id={$loan['LoanID']}' class='btn btn-danger' style='padding: 5px 10px;'>Delete</a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='11' style='text-align: center; color: #999;'>No loans found. <a href='setup.php'>Click here to initialize database</a></td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
