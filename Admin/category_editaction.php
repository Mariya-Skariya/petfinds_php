<?php
include("../dboperation.php");
$obj=new dboperation();


if(isset($_POST["submit"]))
{
	$catname=$_POST['catname'];
    $catid=$_POST["catid"];
    $photo=$_FILES['photo']['name'];
    move_uploaded_file($_FILES["photo"]["tmp_name"], "../uploads/" . $photo);

    $sql="update tbl_category set catname='$catname',photo='$photo' where catid=$catid";
    $res=$obj->executequery($sql);
	echo "<script>alert('Updated sucessfully!!');window.location='category_view.php'</script>";
	    

}
?>












<?php
include_once("../dboperation.php");
$obj=new dboperation();
if (isset($_POST['submit']))
{
    $id=$_POST['Category_id'];
    $Category_name=$_POST['cname'];
    $Category_description=$_POST['desc'];
    $Categoryimg=$_FILES["Categoryimg"]["name"];
    move_uploaded_file($_FILES["Categoryimg"]["tmp_name"], "../Uploads/".$Categoryimg);
    if($Categoryimg=='')
    {
    $sql1="UPDATE tblcategory set Categoryname='$Category_name',Description='$Category_description' where Category_id=$id";
    $result=$obj->executequery($sql1);
    }
    else{
        $sql="UPDATE tblcategory set Categoryname='$Category_name', Categoryimg='$Categoryimg',Description='$Category_description' where Category_id=$id";
    $result=$obj->executequery($sql);
    }
    if ($result == 1){
     echo "<script>alert('Saved Succesfully');window.location='cateview.php' </script>";
    }
    else{
     echo "<script>alert('Registration failed');window.location='cateview.php' </script>";
    }
}
?>