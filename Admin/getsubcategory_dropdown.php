<?php
	if(isset($_POST["catid"])) 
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

  <option value="<?php echo $row['subcatid']; ?>">
    <?php echo $row['subcatname']; ?>
  </option>
  
      
  <?php
}
	}
?>

		