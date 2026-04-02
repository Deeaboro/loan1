<?php
include 'Connect.php';
session_start();

if(isset($_POST['apply'])){
    $user_id = 1; // test ke liye (real me session se user_id lo)
    $loan_amount = $_POST['loan_amount'];
    $loan_type = $_POST['loan_type'];
    $duration = $_POST['duration'];
    $status = "Pending";

    $sql = "INSERT INTO loans (user_id, loan_amount, loan_type, duration, status) 
            VALUES ('$user_id', '$loan_amount', '$loan_type', '$duration', '$status')";

    if($conn->query($sql) === TRUE){
        echo "Loan applied successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>