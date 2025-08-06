


<?php
  include("header.php");
  ?>


	
	<script src="../jquery-3.6.0.min.js"></script>
	<script>
		$(document).ready(function() {
            // alert("a")
			$("#catid").change(function() {
              //  alert("a1")
				var cat_id = $(this).val();


                // alert(cat_id)

                
				$.ajax({
					url: "getsubcategory.php",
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






</head>
<body>
   
        <?php
        include_once("../dboperation.php");
        $obj=new dboperation();
        $sql="select * from tbl_category";
        
        $result=$obj->executequery($sql);
        ?>


<div class="col-md-6 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">View Subcategories</h4>
      <p class="card-description">Select a subcategory to view locations</p>
     
        <div class="form-group">
          <label>Select a Category</label>
          <select class="form-control" name="catid" id="catid" 
          onchange="this.form.submit()">
          
            <option value="">--------Select -----------</option>
            
            
            <?php
            while ($r = mysqli_fetch_array($result)) 
            { ?>
              <option value="<?php echo $r["catid"]; ?>">
                <?php echo $r["catname"]; ?>
              </option>
            <?php } ?>


          </select>
        </div>
      
   

  <table class="table table-striped">
    <thead>
      <tr>
        <th>Sl.No</th>
        <th>Subcategory Name</th>
        <th>image</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody id="subcat">
     
      
     
    </tbody>
  </table>




  </div>
  </div>
</body>
</html>


