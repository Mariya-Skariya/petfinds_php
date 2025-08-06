<?php
include("../dboperation.php");
$obj=new dboperation();

if(isset($_GET["catid"])) {
  $catid=$_GET["catid"];

   $sql="select * from tbl_category where catid=$catid";
  $res=$obj->executequery($sql);
  $display=mysqli_fetch_array($res);


  // Store the image filenames in an array
  $imageFiles = ["../uploads/" . $display["photo"]];


   // Delete each image file from the array
  foreach ($imageFiles as $file) 
  {
    if (file_exists($file)) {
        unlink($file);
    }
  }
  
  $sql="delete from tbl_category where catid=$catid";
  $res=$obj->executequery($sql);
 
  
  }

  echo "<script>alert('Deleted Successfully!!');window.location='category_view.php'</script>";

?>
