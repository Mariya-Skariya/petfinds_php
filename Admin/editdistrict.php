<?php
include_once('header.php');
include_once('../dboperation.php');
$obj=new dboperation();
if(isset($_GET["districtid"]))
{
  $did=$_GET["districtid"];
  $sql="select* from tbl_district where districtid='$did'";
   $res=$obj->executequery($sql);
   $display=mysqli_fetch_array($res);
}
?>



<div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">District Registration</h4>
                  <p class="card-description">
                    
                  </p>
                  <form  action="editdistrict_action.php" class="forms-sample" method="post">
                    <div class="form-group">
                      <label for="exampleInputUsername1">District name</label>
                      <input type="text" class="form-control"  name="districtname" id="districtname" placeholder="District name" value="<?php echo $display["districtname"];?>">
                    </div>
                    
                    <input type="hidden" name="did" value="<?php echo $display["districtid"];?>">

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