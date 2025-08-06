<?php
include("../dboperation.php");
$obj=new dboperation();

if(isset($_POST["submit"]))
{

  $did=$_POST["detailsid"];

$qry="select * from tbl_cart where detailsid=$did";
  $result=$obj->executequery($qry);
  $display=mysqli_fetch_array($result);

  $sql="delete from tbl_cart where detailsid=$did";
  $res=$obj->executequery($sql);
 
  
    
  }

  echo "<script>alert('Removed Successfully!!');window.location='view_cart.php'</script>";

?>
