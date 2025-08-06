<?php
include_once('header.php');
include_once('../dboperation.php');
$obj=new dboperation();


if(isset($_GET["catid"]))
{
  $cid=$_GET["catid"];
  $sql="select* from tbl_category where catid='$cid'";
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
                  <h4 class="card-title">Category Updation</h4>
                  <p class="card-description">
                    Enter Category name
                  </p>
                  <form  action="category_editaction.php" class="forms-sample" method="post" enctype="multipart/form-data">

                    <div class="form-group">
                      <label for="exampleInputUsername1">Category name</label>
                      <input type="text" class="form-control"  name="catname" id="catname"  value="<?php echo $display["catname"];?>">  
                    </div>
                    <label class="form-label" for="customFile"></label>

                    <td> 
                    <img src="../uploads/<?php echo $display['photo']; ?>" alt="image" style="width: 120px; height: 80px; object-fit: cover; border-radius: 5px;" />
                    </td><br>

                    <input type="file" class="form-control" id="photo" name="photo" required />
                    </div>
                    
                    <input type="hidden" name="Category_id" value="<?php echo $display["catid"];?>">
                    
                    <button type="submit"  name="submit" class="btn btn-primary mr-2">Submit</button>
                   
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