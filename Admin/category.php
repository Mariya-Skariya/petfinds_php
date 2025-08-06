<?php
include_once('header.php');
include_once('../dboperation.php');
$obj=new dboperation();
?>



<div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Category Registration</h4>
                  <p class="card-description">
                    Enter Category name
                  </p>
                  <form  action="category_action.php" class="forms-sample" method="post" enctype="multipart/form-data">

                    <div class="form-group">
                      <label for="exampleInputUsername1">Category name</label>
                      <input type="text" class="form-control"  name="catname" id="catname" placeholder="District name">
                    </div>

                    
                    <label class="form-label" for="customFile">Category Image</label>
                    <input type="file" class="form-control" id="photo" name="photo" required />
                    </div>
                    
                   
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