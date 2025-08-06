

<?php
include_once 'guestheader.php';
?>



<?php
include_once("../dboperation.php");
$obj=new dboperation();
$sql="select * from tbl_district";  
$res = $obj->executequery($sql);

?>





<script src="../jquery-3.6.0.min.js"></script>
	<script>
		$(document).ready(function() {
            // alert("a")
			$("#districtid").change(function() {
              //  alert("a1")
				var dis_id = $(this).val();


                // alert(cat_id)

                
				$.ajax({
					url: "../getlocation_dropdown.php",
					method: "POST",
					data: { districtid: dis_id },
					success: function(response) 
                    {
						$("#location").html(response);
					},
					error: function() 
                    {
						$("#location").html("Error occurred while getting location!");
					}
				});
			});
        });

	</script>
		






<section id="register" style="background: url('images/background-img.png') no-repeat;">
  <div class="container">
    <div class="row my-5 py-5">
      <div class="offset-md-3 col-md-6 my-5">
        <h2 class="display-3 fw-normal text-center">Customer <span class="text-primary">Registration</span></h2>

        <form action="customerreg_action.php" method="post" class="bg-light p-4 rounded-3 shadow-sm">

          <div class="row mb-3">
            <div class="col-md-6">
              <input type="text" class="form-control form-control-lg" name="name" id="name" placeholder="Enter Name">
            </div>
            <div class="col-md-6">
              <input type="text" class="form-control form-control-lg" name="phone" id="phone" placeholder="Contact">
            </div>
          </div>


          <div class="row mb-3">
            
            <div class="col-md-6">
              <input type="text" class="form-control form-control-lg" name="housename" id="housename" placeholder="House name">
            </div>

            <div class="col-md-6">
              <input type="email" class="form-control form-control-lg" name="email" id="email" placeholder="Email">

             </div> 
          </div>



          <div class="row mb-3">
  <div class="col-md-6">
    <select class="form-control form-control-lg" name="district" id="districtid">
      <option selected disabled>Choose District</option>

            <?php
        while($display= mysqli_fetch_array($res))
        { ?>
        <option value="<?php echo $display["districtid"]?>"> <?php
        echo $display["districtname"]?> </option> <?php
        }
        ?>



      <!-- Add more districts as needed -->
    </select>
  </div>


  <div class="col-md-6">
    <select class="form-control form-control-lg" name="location" id="location">
      <option selected disabled>Choose Location</option>
      
    </select>
  </div>
</div>

          <div class="row mb-3">
            <div class="col-md-6">
              <input type="text" class="form-control form-control-lg" name="username" id="username" placeholder="Username">
            </div>
            <div class="col-md-6">
              <input type="password" class="form-control form-control-lg" name="password" id="password" placeholder="Password">
            </div>
          </div>

          <div class="d-grid gap-2">
            <button type="submit" name="submit" class="btn btn-dark btn-lg rounded-1">Register it now</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>



  <?php
include_once 'guestfooter.php';
?>