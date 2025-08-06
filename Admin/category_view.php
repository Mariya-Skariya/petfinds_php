<?php
  include("header.php");
  include("../dboperation.php");
                    $obj=new dboperation();
                    $s=1;
                    $sql="select * from tbl_category";
                    $res=$obj->executequery($sql);
                    
  ?>
  

       <!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title"> Categories </h3>
      
    </div>
    <div class="row">
      <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
           


          
            <br>
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th> Sl.No </th>
                    <th> name </th> 
                    <th> Image </th> 
                    <th> Action </th>
                  </tr>
                </thead>
                <tbody>


                  <?php
                    while($display=mysqli_fetch_array($res)) {
                  ?>

                  <tr>
                    <td class="py-1"><?php echo $s++;?></td>
                    
                    <td> <?php echo $display["catname"];?></td>


          

                    <td> 
                    <img src="../uploads/<?php echo $display['photo']; ?>"  />
                    </td>

                    

                    <td>
                      <a href="category_edit.php?catid=<?php echo $display["catid"];?>"  class="btn btn-primary">Edit</a>

                      <a href="category_delete.php?catid=<?php echo $display["catid"];?>"  class="btn btn-danger" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
                    </td>
                  </tr>

                  
                  <?php
                    }
                  ?>

                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- content-wrapper ends -->
</div>
</div>
    </div>
  </div>
  <?php
  include("footer.php");
  ?>