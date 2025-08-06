<?php
session_start();    
include_once("customerheader.php");
include_once("../dboperation.php");
$obj = new dboperation();
$loginId = $_SESSION['loginId'];


$sql = "SELECT * FROM tbl_cart
INNER JOIN tbl_product ON tbl_cart.productid = tbl_product.productid
INNER JOIN tbl_customer ON tbl_cart.customerid = tbl_customer.customerid
INNER JOIN tbl_cartmaster ON tbl_cart.masterid = tbl_cartmaster.masterid
WHERE tbl_cartmaster.status='paid' AND tbl_customer.loginid = '$loginId'";

$res = $obj->executequery($sql);
?>

<!-- Bootstrap CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-10">
    <h3 class="mb-4 text-primary"><i class="bi bi-bag-check-fill me-2"></i>My Orders</h3>
     

      <?php while($order = mysqli_fetch_array($res)) {
        $total = $order['price'] * $order['quantity'];
      ?>
        <div class="card shadow-sm mb-4">
          <div class="card-body">
            <div class="row align-items-center">

             
              <div class="col-md-4 d-flex align-items-center">
                <img src="../uploads/<?php echo $order['photo']; ?>" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;" alt="">
                <div class="ms-3">
                  <h6 class="mb-0"><?php echo $order['productname']; ?></h6>
                  <small class="text-muted">₹<?php echo $order['price']; ?></small>
                </div>
              </div>

              
              <div class="col-md-4 text-center">
                <span >Qty: <?php echo $order['quantity']; ?></span><br>
                <strong class="text-dark">₹<?php echo $order['amount']; ?></strong>
              </div>

              
              <div class="col-md-4 text-end">
              <span><i class="bi bi-check-circle me-1" style="color:green;"></i>Paid</span><br>
              <small class="text-muted">On: <?php echo $order['date']; ?></small>
              </div>

            </div>
          </div>
        </div>
      <?php } ?>

    </div>
  </div>
</div>

<?php include_once("customerfooter.php"); ?>
