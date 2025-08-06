<?php
include("../dboperation.php");
$obj=new dboperation();
if(isset($_POST["submit"]))
{
	$locationname=$_POST['locationname'];
    $locationid=$_POST["lid"];
    $sql="update tbl_location set locationname='$locationname' where locationid=$locationid";
    $res=$obj->executequery($sql);
    $districtid=$_POST['districtid'];
    $sql="update tbl_location set districtid='$districtid' where locationid=$locationid";
    $res=$obj->executequery($sql);
	echo "<script>alert('Updated sucessfully!!');window.location='location_view.php'</script>";
	    

}
?>