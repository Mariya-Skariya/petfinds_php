<?php
include("../dboperation.php");
$obj=new dboperation();
if(isset($_POST["submit"]))
{
	$q=$_POST['quantity'];
    $price= $_POST['price'];

    $amount = $price * $q;
    $detailsid=$_POST["detailsid"];

    $sql="update tbl_cart set quantity='$q',amount='$amount' where detailsid=$detailsid";
    $res=$obj->executequery($sql);
	header("Location: view_cart.php");
    exit();

}
?>