<?php
	if(isset($_POST["districtid"])) 
	{
		$districtid = $_POST["districtid"];

		// You can replace this code with a database query to retrieve the states for the selected country
		include_once("dboperation.php");
        $sql="select * from tbl_location where districtid=$districtid";
        $obj=new dboperation();
        $result=$obj->executequery($sql);
        $s=1;
?>

        <option value="">Choose Location</option>
<?php
while($row=mysqli_fetch_array($result))
{
?>
   
  <option value="<?php echo $row['locationid']; ?>">
    <?php echo $row['locationname']; ?>
  </option>
  
      
  <?php
}
	}
?>

		