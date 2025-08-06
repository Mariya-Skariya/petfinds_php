<?php
	
	{
		$catid = $_POST["catid"];


		// You can replace this code with a database query to retrieve the states for the selected country
		include_once("../dboperation.php");
        $sql="select * from tbl_subcat where catid=$catid";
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
        <td><?php echo $row["subcatname"]; ?></td>
        <td> 
         <img src="../uploads/<?php echo $row['photo']; ?>
         
         " alt="image" style="width: 120px; height: 80px; object-fit: cover; border-radius: 5px;" />
          </td>
       
        <td>
          <a href="subcat_edit.php?subcatid=<?php echo $row["subcatid"];?>" class="btn btn-primary">Edit</a>
          <a href="subcat_delete.php?subcatid=<?php echo $row["subcatid"];?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
        </td>
      </tr>
      
      
      
      <?php
}
	}
?>

		
	

