<?php
session_start();
$username=$_POST["username"];
$password=$_POST["password"];
require_once("../dboperation.php");
$obj=new dboperation();

$sql="select * from login where username='$username' and password='$password'";
$res=$obj->executequery($sql);

if(mysqli_num_rows($res)==1)
{
	$row=mysqli_fetch_array($res);

		$_SESSION["loginId"]=$row["loginid"];
		$_SESSION["username"]=$row["username"];

		
        if($row["role"]=="admin")
	{
		
		header("location:..\Admin\adminhome.php");
	}
	
	else if($row["role"]=="User")	
	{
		if($row["status"]=="confirmed")
		{
			header("location:..\Customer\customerhome.php");
		}
		
	}
	
}

else
{
	echo "<script>alert('Invalid Username/Password!!'); window.location='login.php'</script>";;
}

?>