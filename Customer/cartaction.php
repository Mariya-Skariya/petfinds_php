<?php
session_start();
include_once("customerheader.php");
include_once("../dboperation.php");
$obj = new dboperation();
if(isset($_POST['submit'])){
    $pid = $_POST['productid'];
    $price= $_POST['price'];
    $amount = $price * $_POST['quantity'];
    $status='cart';
    $quantity = $_POST['quantity'];

    
    $uid = $_SESSION['loginId'];
    $cid ="SELECT customerid FROM tbl_customer WHERE loginid='$uid'";
    $res=$obj->executequery($cid);
    $row=mysqli_fetch_array($res);
    $cid = $row['customerid'];

    $sql = "SELECT * FROM tbl_cart WHERE customerid='$cid' AND productid='$pid' and status='cart'";
    $res=$obj->executequery($sql);
    $rows=mysqli_num_rows($res);    
    if($rows>0){
        echo "<script>alert('Product already in cart');window.location='view_cart.php';</script>";
    }
    
    else
    
    {
        $sql = "INSERT INTO tbl_cart (productid, quantity, amount, customerid, status) VALUES ('$pid', '$quantity', '$amount', '$cid', '$status')";
        $obj->executequery($sql);
        echo "<script>window.location='view_cart.php';</script>";
    }
}
?>
<?php
include_once("customerfooter.php");
?>