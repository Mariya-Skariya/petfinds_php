<?php
session_start();
include_once("customerheader.php");
include("../dboperation.php");
$obj = new dboperation();

$loginId = $_SESSION['loginId'];

$sql = "SELECT * FROM tbl_cart 
        INNER JOIN tbl_customer ON tbl_cart.customerid = tbl_customer.customerid
        INNER JOIN tbl_product ON tbl_cart.productid = tbl_product.productid 
        WHERE tbl_customer.loginid = '$loginId' AND tbl_cart.status = 'cart'";
$res = $obj->executequery($sql);

$grandTotal = 0;
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-10">
      <h3 class="mb-4 text-primary"><i class="bi bi-truck me-2"></i>Checkout Details</h3>

      <!-- Product Summary Card -->
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-light fw-bold">Your Order Summary</div>
        <div class="card-body">
          <?php while ($row = mysqli_fetch_array($res)) { 
              $itemTotal = $row['price'] * $row['quantity'];
              $grandTotal += $itemTotal;
          ?>
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
              <div class="d-flex align-items-center">
                <img src="../uploads/<?php echo $row['photo']; ?>" alt="" style="width: 60px; height: 60px; object-fit: cover;" class="rounded">
                <div class="ms-3">
                  <h6 class="mb-0"><?php echo $row['productname']; ?></h6>
                  <small class="text-muted">Qty: <?php echo $row['quantity']; ?> x ₹<?php echo number_format($row['price'], 2); ?></small>
                </div>
              </div>
              <strong>₹<?php echo number_format($itemTotal, 2); ?></strong>
            </div>
          <?php } ?>
        </div>
      </div>

      <!-- Checkout Form -->
      <form action="Payment.php" method="post" class="card shadow p-4">

        <h5 class="mb-3">Delivery Details</h5>

        <div class="mb-3">
          <label for="fullname" class="form-label">Full Name</label>
          <input type="text" name="fullname" id="fullname" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="phone" class="form-label">Phone Number</label>
          <input type="tel" name="phone" id="phone" class="form-control" pattern="[0-9]{10}" required>
        </div>

        <div class="mb-3">
          <label for="address" class="form-label">Delivery Address</label>
          <textarea name="address" id="address" rows="3" class="form-control" required></textarea>
        </div>

        <!-- Hidden Grand Total -->
        <input type="hidden" name="totalAmount" value="<?php echo $grandTotal; ?>">

        <!-- Total + Pay Button -->
        <div class="d-flex justify-content-between align-items-center mt-4">
          <h5 class="fw-bold">Total: ₹<?php echo number_format($grandTotal, 2); ?></h5>
          <button type="submit" name="submit" class="btn btn-success px-4 py-2">
            <i class="bi bi-currency-rupee me-2"></i>Pay Now
          </button>
        </div>

      </form>
    </div>
  </div>
</div>

<?php include_once("customerfooter.php"); ?>
