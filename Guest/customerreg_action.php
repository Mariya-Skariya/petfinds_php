<?php
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['submit']))


    {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $housename=$_POST['housename'];
    $locationid=$_POST['location'];

    $username=$_POST['username'];
    $password=$_POST['password'];
    
    $sqlquery = "SELECT * FROM login WHERE username='$username'";
    $res=$obj->executequery($sqlquery);
    $rows=mysqli_num_rows($res);
    if($rows==1)
    {
          echo "<script>alert('Already Exist!!');window.location='product.php'</script>";
    
    }
    else
    {
        $sql="insert into login (username,password,role,status) VALUES ('$username', '$password', 'User', 'Not confirmed')";
        $res=$obj->executequery($sql);
        
        $loginid=mysqli_insert_id($obj->con);
        
        $sql="insert into tbl_customer (name,email,phone,housename,locationid,loginid) VALUES ('$name', '$email', '$phone', '$housename', '$locationid', '$loginid')";
        $res=$obj->executequery($sql);
        
        if($res==1)


        {
          echo "<script>alert('Registration Succesfully!!');window.location='login.php'</script>";
    
        }
        else
        {
        echo "<script>alert('Registration Failed!!');window.location='product.php'</script>";
}
}
}
?>


















