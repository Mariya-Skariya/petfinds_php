<?php
include("../dboperation.php");
$obj=new dboperation();

if(isset($_GET["subcatid"])) {
  $sid=$_GET["subcatid"];



  $sql="delete from tbl_subcat where subcatid=$sid";
  $res=$obj->executequery($sql);
 
    
  }

  echo "<script>alert('Deleted Successfully!!');window.location='subcat_view.php'</script>";

?>
