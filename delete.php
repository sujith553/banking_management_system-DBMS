<?php
include 'db.php';
$type = $_GET['type'];
$id = $_GET['id'];

try {
    // Temporarily disable foreign key checks
    $conn->query("SET FOREIGN_KEY_CHECKS=0");
    
    if($type == 'branch') {
        $stmt = $conn->prepare("DELETE FROM Branch WHERE branch_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        header("location: branch.php");
    } elseif($type == 'account') {
        $stmt = $conn->prepare("DELETE FROM Account WHERE account_no = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        header("location: account.php");
    } elseif($type == 'customer') {
        $stmt = $conn->prepare("DELETE FROM Customer WHERE customer_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        header("location: customer.php");
    } elseif($type == 'loan') {
        $stmt = $conn->prepare("DELETE FROM loans WHERE LoanID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        header("location: loan.php");
    }
    
    // Re-enable foreign key checks
    $conn->query("SET FOREIGN_KEY_CHECKS=1");
} catch (Exception $e) {
    // Re-enable foreign key checks even on error
    $conn->query("SET FOREIGN_KEY_CHECKS=1");
    echo "Error: " . $e->getMessage();
}
?>