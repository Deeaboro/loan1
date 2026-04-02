<?php
include 'Connect.php';

if(isset($_POST['pay'])){
    $loan_id = $_POST['loan_id'];
    $amount = $_POST['amount'];
    $payment_date = date('Y-m-d');

    $sql = "INSERT INTO payments (loan_id, amount, payment_date) 
            VALUES ('$loan_id', '$amount', '$payment_date')";

    if($conn->query($sql) === TRUE){
        echo "Payment successful!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>