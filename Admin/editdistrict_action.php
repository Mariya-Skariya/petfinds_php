<?php
include("../dboperation.php");
$obj=new dboperation();
if(isset($_POST["submit"]))
{
	$districtname=$_POST['districtname'];
    $did=$_POST["did"];
    $sql="update tbl_district set districtname='$districtname' where districtid=$did";
    $res=$obj->executequery($sql);
	echo "<script>alert('Updated sucessfully!!');window.location='districtview.php'</script>";
	    

}
?>