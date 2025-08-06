<?php
include("header.php");
?>


<?php
include("../dboperation.php");
$obj=new dboperation();
if(isset($_GET["subcatid"]))
{

  $subcatid=$_GET["subcatid"];
  $sql="select* from tbl_subcat where subcatid='$subcatid'";
   $res=$obj->executequery($sql);
   $display=mysqli_fetch_array($res);

   $qry1 = "SELECT * FROM tbl_category"; 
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
                    <h4 class="card-title">Subcat Edit</h4>
                    <form class="forms-sample" action="subcat_editaction.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>category name</label>
                    <select name="catid" class="form-control"> 
                        <option>--Select District--</option>


                        <?php 
                        while ($r1 = mysqli_fetch_array($rr)) { 
                            $selected = ($display["catid"] == $r1["catid"]) ? "selected=selected" : ""; 
                            echo "<option value='" . $r1["catid"] . "' $selected>" . $r1["catname"] . "</option>"; 
                        } 
                        ?> 
                    </select> 
                    </div>
                      <div class="form-group">
                        <label for="exampleInputName1">Subcat Name</label>
                        <input type="text" class="form-control" id="subcatname" name="subcatname" placeholder="subcatname" value="<?php echo $display["subcatname"];?>">
                      </div> 
                      
                      <td> 
                    <img src="../uploads/<?php echo $display['photo']; ?>" alt="image" style="width: 120px; height: 80px; object-fit: cover; border-radius: 5px;" />
                    </td><br>

                    <input type="file" class="form-control" id="photo" name="photo" required />
                    </div>

                     
                      <input type="hidden" name="sid" value="<?php echo $display["subcatid"];?>">
                      <input type="hidden" name="h2" value="<?php echo $display["photo"];?>">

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