<?php
include_once 'customerheader.php';
?>




<?php
                    include("../dboperation.php");
                    $obj=new dboperation();
                    $s=1;
                    $pid=$_GET["productid"];
                    $sql="select * from tbl_product where productid='$pid'";
                    $res=$obj->executequery($sql);
                    while($display=mysqli_fetch_array($res)) {
                  ?>

<section id="product-view" class="my-5">
  <div class="container py-5 my-5">
    <div class="row mt-5">
      <div class="col-md-6">
        <form action="cartaction.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="productid" value="<?php echo $display["productid"];?>">
            <input type="hidden" name="price" value="<?php echo $display["price"];?>">
            <input type="hidden" name="photo" value="<?php echo $display["photo"];?>">

          
        <div class="position-relative">
        <img src="../uploads/<?php echo $display["photo"]; ?>" class="img-fluid rounded-4" alt="image" style="width: 400px; height: 300px;">
        <div class="z-1 position-absolute top-0 start-0 rounded-3 m-2 px-3 pt-1 bg-light">
            <h3 class="secondary-font text-primary m-0">New</h3>
            <p class="secondary-font fs-6 m-0">Arrival</p>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="ps-md-5 mt-4 mt-md-0">
          <h2 class="display-4 fw-semibold mb-3"><?php echo $display["productname"];?></h2>


          <p class="fs-5 text-muted mb-4">
          <?php echo $display["description"];?></p>


          <h4 class="text-dark fw-bold mb-4">$<?php echo $display["price"];?></h4>

          <div class="d-flex align-items-center mb-4">
  <h5 class="text-dark fw-bold mb-0 me-3">Quantity</h5>
  <input type="number" name="quantity" class="form-control w-auto"  style="width: 100px;">
</div>


          <div class="d-flex gap-3">
            <button  type="submit" name="submit" class="btn btn-dark btn-lg text-uppercase rounded-1">Add to Cart</button>

            </form>
            <a href="#" class="btn btn-outline-dark btn-lg text-uppercase rounded-1">Back to Shop</a>
          </div>
          <div class="mt-5">
            <!-- <h5 class="mb-3">Product Details:</h5>
            <ul class="list-unstyled fs-6 text-muted">
              <li>- Material: Soft fleece & memory foam</li>
              <li>- Size: 24"x18"x8"</li>
              <li>- Machine washable</li>
              <li>- Suitable for small to medium pets</li>
            </ul> -->
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<?php
                    }             
include_once 'customerfooter.php';
?>