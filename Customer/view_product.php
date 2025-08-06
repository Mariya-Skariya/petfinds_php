<?php
include_once 'customerheader.php';
?>


<section id="clothing" class="my-5 overflow-hidden">
    <div class="container pb-5">

      <div class="section-header d-md-flex justify-content-between align-items-center mb-3">
        <h2 class="display-3 fw-normal"> Products</h2>
      </div>

      


                


      <div class="products-carousel swiper">
        <div class="swiper-wrapper">





        <?php
                    include("../dboperation.php");
                    $obj=new dboperation();
                    $s=1;
                    $sid=$_GET["subcatid"];
                    $sql="select * from tbl_product where subcatid='$sid'";
                    $res=$obj->executequery($sql);
                    while($display=mysqli_fetch_array($res)) {
                  ?>



          <div class="swiper-slide">
            
            <div class="card position-relative">
            <a href="single-product.html">
            <img src="../uploads/<?php echo $display["photo"]; ?>" class="img-fluid rounded-4" alt="image" style="width: 400px; height: 300px;">
            </a>
              <div class="card-body p-0">
                <a href="single-product.html">
                  <h3 class="card-title pt-4 m-0"><?php echo $display["productname"];?></h3>
                </a>

                <div class="card-text">
                  <span class="rating secondary-font">
                    <iconify-icon icon="clarity:star-solid" class="text-primary"></iconify-icon>
                    <iconify-icon icon="clarity:star-solid" class="text-primary"></iconify-icon>
                    <iconify-icon icon="clarity:star-solid" class="text-primary"></iconify-icon>
                    <iconify-icon icon="clarity:star-solid" class="text-primary"></iconify-icon>
                    <iconify-icon icon="clarity:star-solid" class="text-primary"></iconify-icon>
                    5.0</span>


                  <div class="d-flex flex-wrap mt-3">
                    <a href="single_view.php?productid=<?php echo $display["productid"];?>" class="btn-cart me-3 px-4 pt-3 pb-3">
                      <h5 class="text-uppercase m-0">View more</h5>
                    </a>
                    <a href="#" class="btn-wishlist px-4 pt-3 ">
                      <iconify-icon icon="fluent:heart-28-filled" class="fs-5"></iconify-icon>
                    </a>
                  </div>


                </div>

              </div>
            </div>


            
          

          </div>

          <?php
                    }
                  ?>
          
          
          
          

        </div>
      </div>




      
          
      <!-- / products-carousel -->


    </div>
  </section>


  <?php
include_once 'customerfooter.php';  
?>