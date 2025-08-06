<?php
include("../dboperation.php");
$obj=new dboperation();

if(isset($_POST["submit"]))
{
	$subcatname=$_POST['subcatname'];
    $subcatid=$_POST["sid"];
    $catid=$_POST["catid"];
    if($_FILES['photo']['name']!="")
    {
        $pimg=$_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'],"uploads/".$pimg);
    }
    else
    {
        $pimg=$_POST['h2'];
    }
    $sql="update tbl_subcat set subcatname='$subcatname',photo='$pimg',catid='$catid' where subcatid=$subcatid";
    
    $res=$obj->executequery($sql);

    
	echo "<script>alert('Updated sucessfully!!');window.location='subcat_view.php'</script>";
	    

}
?>