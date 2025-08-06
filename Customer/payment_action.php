<?php
session_start();
include_once("customerheader.php");
include_once("../dboperation.php");
$obj = new dboperation();
if(isset($_POST['submit']))
{
    $total = $_POST['total'];
    $date = date('Y-m-d H:i:s');
    $sql = "INSERT INTO tbl_cartmaster (total, date, status) VALUES ('$total', '$date', 'paid')";
    if ($obj->executequery($sql)) {
        $masterid = mysqli_insert_id($obj->con); // Now safe
    } 
    
    
    
    $customerid = "SELECT customerid FROM tbl_customer WHERE loginid='".$_SESSION['loginId']."'";
    $res = $obj->executequery($customerid); 
    $row = mysqli_fetch_array($res);
    $customerid = $row['customerid'];


   
    $sql = "UPDATE tbl_cart SET status='paid', masterid='$masterid' WHERE customerid='$customerid' AND status='cart'";
    $obj->executequery($sql);


    echo "<script>alert('Payment sucessfull and Order confirmed!');window.location='view_cart.php';</script>";


    
}
?>
<?php
include_once("customerfooter.php");
?>