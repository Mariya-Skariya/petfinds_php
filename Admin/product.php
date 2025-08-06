<?php
include_once('header.php');

?>

<?php
include_once("../dboperation.php");
$obj=new dboperation();
$sql="select * from tbl_category";
$res = $obj->executequery($sql);

?>


	
<script src="../jquery-3.6.0.min.js"></script>
	<script>
		$(document).ready(function() {
            // alert("a")
			$("#catid").change(function() {
            //    alert("a1")
				var cat_id = $(this).val();


                // alert(cat_id)

                
				$.ajax({
					url: "getsubcategory_dropdown.php",
					method: "POST",
					data: { catid: cat_id },
					success: function(response) 
                    {
						$("#subcat").html(response);
					},
					error: function() 
                    {
						$("#subcat").html("Error occurred while getting location!");
					}
				});
			});
		});
	</script>

<div class="main-panel">        
  <div class="content-wrapper">
    <div class="row">
      <div class="col-md-9 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Product Registration</h4>
            <form action="product_action.php" class="forms-sample" method="post" enctype="multipart/form-data">
              
              <!-- Category Dropdown -->
              <div class="form-group">
                <label>Select a Category</label>
                <select class="form-control" name="catid" id="catid">
                  <option>-------- Select Category -----------</option>
                  <?php while($display = mysqli_fetch_array($res)) { ?>
                    <option value="<?php echo $display["catid"]; ?>">
                      <?php echo $display["catname"]; ?>
                    </option>
                  <?php } ?>
                </select>
              </div>

              <!-- Subcategory Dropdown -->
              <div class="form-group">
                <label>Select a Subcategory</label>
                <select class="form-control"  name="subcat" id="subcat">
                
                </select>
              </div>

              <!-- Two Inputs in One Row -->
              <div class="form-group row">
                <div class="col-md-6">
                  <label>Product Name</label>
                  <input type="text" class="form-control" name="productname" id="productname" placeholder="Product Name">
                </div>
                <div class="col-md-6">
                  <label>Price</label>
                  <input type="text" class="form-control" name="price" id="price" placeholder="Price">
                </div>
              </div>

              <!-- Two More Inputs in One Row -->
              <div class="form-group row">
                <div class="col-md-6">
                  <label>count</label>
                  <input type="text" class="form-control" name="count" id="count" placeholder="Quantity">
                </div>
                <div class="col-md-6">
                  <label>Product Image</label>
                  <input type="file" class="form-control" name="photo" id="photo" required>
                </div>
              </div>

              <!-- Description -->
              <div class="form-group">
                <label>Description</label>
                <textarea class="form-control" name="description" id="description" placeholder="Product Description"></textarea>
              </div>

              <!-- Buttons -->
              <button type="submit" name="submit" class="btn btn-primary mr-2">Submit</button>
              <button type="reset" class="btn btn-light">Cancel</button>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

      
<br><br><br><br><br><br><br><br><br>



               
        <!-- content-wrapper ends -->
      <?php
      include_once('footer.php');
      ?>