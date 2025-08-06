<?php
include("../dboperation.php");
$obj=new dboperation();

if(isset($_GET["locationid"])) {
  $lid=$_GET["locationid"];

$qry="select * from tbl_location where locationid=$lid";
  $result=$obj->executequery($qry);
  $display=mysqli_fetch_array($result);

  $sql="delete from tbl_location where locationid=$lid";
  $res=$obj->executequery($sql);
 
    if (file_exists($file)) {
      unlink($file);
    }
  }

  echo "<script>alert('Deleted Successfully!!');window.location='location_view.php'</script>";

?>
