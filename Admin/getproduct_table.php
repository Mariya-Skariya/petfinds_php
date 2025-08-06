<?php
	if(isset($_POST["subcatid"])) 
	{
		$subcatid = $_POST["subcatid"];

		// You can replace this code with a database query to retrieve the states for the selected country
		include_once("../dboperation.php");
        $sql="select * from tbl_product where subcatid=$subcatid";
        $obj=new dboperation();
        $result=$obj->executequery($sql);
        $s=1;
?>

<?php
while($row=mysqli_fetch_array($result))
{
?>

<tr>
        <td><?php echo $s++; ?></td>
        <td><?php echo $row["productname"]; ?></td>
        <td> 
         <img src="../uploads/<?php echo $row['photo']; ?>" alt="image" style="width: 120px; height: 80px; object-fit: cover; border-radius: 5px;" />
          </td>
       
        <td>
          <a href="" class="btn btn-primary">Edit</a>
          <a href="" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
        </td>
      </tr>
      
      
      
      <?php
}
	}
?>

		
	

