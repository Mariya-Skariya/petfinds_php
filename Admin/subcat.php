<?php
include_once('header.php');

?>

<?php
include_once("../dboperation.php");
$obj=new dboperation();
$sql="select * from tbl_category";
$res = $obj->executequery($sql);

?>





<div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Subcategory Registration</h4>
                  <p class="card-description">
                    
                  </p>
                  <form  action="subcat_action.php" class="forms-sample" method="post" enctype="multipart/form-data">
                    <div class="form-group">


                    <label>select a category</label>


                    
                    <select class="form-control" name="catid"
                    id="catid" onchange="this.form.submit()">

                    <option>--------Select category-----------</option>
<?php
while($display= mysqli_fetch_array($res))
{ ?>


<option value="<?php echo $display["catid"]?>"> <?php
echo $display["catname"]?> </option> <?php
}
?>
</select>


                      <label for="exampleInputUsername1">suncat name</label>
                      <input type="text" class="form-control"  name="subcatname" id="subcatname" placeholder="sub category name">
                    </div>

                    <label class="form-label" for="customFile">SubCategory Image</label>
                    <input type="file" class="form-control" id="photo" name="photo" required />
                    </div>
                    
                    
                   
                    <button type="submit"  name="submit" class="btn btn-primary mr-2">Submit</button>
                    <button class="btn btn-light">Cancel</button>



                  </form>
                </div>
              </div>
            </div>
            </div>
              
<br><br><br><br><br><br><br><br><br>



               
        <!-- content-wrapper ends -->
      <?php
      include_once('footer.php');
      ?>