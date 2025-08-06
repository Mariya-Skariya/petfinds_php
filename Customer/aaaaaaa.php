<?php
session_start();
include_once("../dboperation.php");

$obj = new dboperation();
$customerid = $_SESSION["customerid"];

if (isset($_POST["submit"])) {
    $totalAmount = $_POST["submit"];
    $bookingDate = date("Y-m-d");
    $paymentDate = date("Y-m-d");
    $status = "Paid";

    // Step 1: Insert into tbl_cart
    $cartSql = "INSERT INTO tbl_cart (bookingdate, grandtotal, status) 
                VALUES ('$bookingDate', '$totalAmount', '$status')";
    $obj->query($cartSql);

    $cartId = mysqli_insert_id($obj->con);

    // Step 2: Insert into tbl_payment
    $paymentSql = "INSERT INTO tbl_payment (cartid, totalamount, status, paymentdate) 
                   VALUES ('$cartId', '$totalAmount', '$status', '$paymentDate')";
    $obj->query($paymentSql);

    // Step 3: Update bookings with cartid = 0
    $updateBookingSql = "UPDATE tbl_booking 
                         SET cartid = '$cartId', status = 'paid' 
                         WHERE cartid = 0 AND customerid = '$customerid'";
    $obj->query($updateBookingSql);

    echo "<script>alert('Payment successful!'); window.location='customerhome.php';</script>";
}
?>