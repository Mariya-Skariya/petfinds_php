<?php
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['submit']))
    {
    $subcatname=$_POST['subcatname'];
    $catid=$_POST['catid'];
    $photo=$_FILES['photo']['name'];
    move_uploaded_file($_FILES["photo"]["tmp_name"], "../uploads/" . $photo);
// ------------------------------------------------
    $sqlquery="SELECT * FROM tbl_subcat where subcatname='$subcatname' and catid='$catid'";
    $result=$obj->executequery($sqlquery);

    $rows=mysqli_num_rows($result);
    if($rows==1)
    {
          echo "<script>alert('Already Exist!!');window.location='subcat.php'</script>";
    
    }
    else
    // --------------------------------------
    {
       $sql="INSERT INTO tbl_subcat (subcatname,catid,photo) VALUES('$subcatname','$catid','$photo')";
        $result=$obj->executequery($sql);
        if($result==1)
        {
          echo "<script>alert('Registration Succesfully!!');window.location='subcat.php'</script>";
    
        }
        else
        {
        echo "<script>alert('Registration Failed!!');window.location='subcat.php'</script>";
}
}
}
?>