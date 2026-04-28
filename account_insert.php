<?php
include 'db.php';

$acc  = $_POST['account_no'];
$cust = $_POST['customer_id'];
$type = $_POST['account_type'];
$bal  = $_POST['balance'];

$sql = "INSERT INTO Account (account_no, customer_id, account_type, balance) 
        VALUES ('$acc', '$cust', '$type', '$bal')";

if($conn->query($sql)) {
    header("Location: account.php");
} else {
    echo "Error: " . $conn->error;
}
?>