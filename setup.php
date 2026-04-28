<?php
include 'db.php';

// Create Loan table if it doesn't exist
$create_loan_table = "
CREATE TABLE IF NOT EXISTS loans (
    LoanID INT(11) AUTO_INCREMENT PRIMARY KEY,
    CustomerID INT(11) NOT NULL,
    BranchID INT(11),
    LoanType VARCHAR(30) NOT NULL,
    LoanAmount DECIMAL(14,2),
    InterestRate DECIMAL(5,2),
    TenureMonths INT(11) NOT NULL,
    StartDate DATE NOT NULL,
    EndDate DATE,
    Status VARCHAR(20) DEFAULT 'Pending',
    OutstandingBalance DECIMAL(14,2),
    FOREIGN KEY (CustomerID) REFERENCES Customer(customer_id) ON DELETE CASCADE,
    FOREIGN KEY (BranchID) REFERENCES Branch(branch_id) ON DELETE CASCADE
)";

if($conn->query($create_loan_table)){
    echo "✅ Loans table created successfully!<br>";
} else {
    echo "❌ Error creating Loans table: " . $conn->error . "<br>";
}

// Create other tables if they don't exist
$create_branch_table = "
CREATE TABLE IF NOT EXISTS Branch (
    branch_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    branch_name VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL
)";

$create_customer_table = "
CREATE TABLE IF NOT EXISTS Customer (
    customer_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20)
)";

$create_account_table = "
CREATE TABLE IF NOT EXISTS Account (
    account_no INT(11) PRIMARY KEY,
    customer_id INT(11) NOT NULL,
    account_type VARCHAR(50),
    balance DECIMAL(14,2),
    FOREIGN KEY (customer_id) REFERENCES Customer(customer_id) ON DELETE CASCADE
)";

$create_transaction_table = "
CREATE TABLE IF NOT EXISTS Transaction (
    transaction_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    account_no INT(11) NOT NULL,
    transaction_type VARCHAR(20),
    amount DECIMAL(14,2),
    transaction_date DATE,
    FOREIGN KEY (account_no) REFERENCES Account(account_no) ON DELETE CASCADE
)";

$conn->query($create_branch_table);
$conn->query($create_customer_table);
$conn->query($create_account_table);
$conn->query($create_transaction_table);

echo "✅ All tables set up successfully!<br>";
echo "<a href='index.php'>Go to Dashboard</a>";
?>
