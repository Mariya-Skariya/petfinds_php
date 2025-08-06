<?php
include("header.php");
?>


<?php
include("../dboperation.php");
$obj=new dboperation();
if(isset($_GET["locationid"]))
{
  $locationid=$_GET["locationid"];
  $sql="select* from tbl_location where locationid='$locationid'";
   $res=$obj->executequery($sql);
   $display=mysqli_fetch_array($res);
   $qry1 = "SELECT * FROM tbl_district"; 
$rr = $obj->executequery($qry1); 
}
?>


        <!-- partial -->
        <div class="main-panel" >
          <div class="content-wrapper">
            
            <div class="row">
           
              
              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Location Edit</h4>
                    <form class="forms-sample" action="location_editaction.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>District name</label>
                    <select name="districtid" class="form-control"> 
                        <option>--Select District--</option>


                        <?php 
                        while ($r1 = mysqli_fetch_array($rr)) { 
                            $selected = ($display["districtid"] == $r1["districtid"]) ? "selected=selected" : ""; 
                            echo "<option value='" . $r1["districtid"] . "' $selected>" . $r1["districtname"] . "</option>"; 
                        } 
                        ?> 
                    </select> 
                    </div>
                      <div class="form-group">
                        <label for="exampleInputName1">Location Name</label>
                        <input type="text" class="form-control" id="locationname" name="locationname" placeholder="locationname" value="<?php echo $display["locationname"];?>">
                      </div> 
                      
                     
                      <input type="hidden" name="lid" value="<?php echo $display["locationid"];?>">
                      <button type="submit" name="submit" class="btn btn-primary mr-2">Update</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>
            </div></div></div>
          </div>

          <?php
include("footer.php");
?>