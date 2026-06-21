<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">

<?php
if(isset($_GET['add'])){
    $_SESSION['cart'][] = $_GET['add'];
}

$cart = $_SESSION['cart'] ?? [];
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h2 class="card-title mb-4 text-center">Your Cart</h2>

                    <?php if(empty($cart)){ ?>
                        <div class="alert alert-warning text-center" role="alert">
                            No items in cart
                        </div>
                    <?php } else { ?>
                        <ul class="list-group mb-4">
                            <?php foreach($cart as $item){ ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Product ID: <?php echo $item; ?></span>
                                    <span class="badge bg-primary rounded-pill">Qty 1</span>
                                </li>
                            <?php } ?>
                        </ul>

                        <div class="d-grid">
                            <a href="checkout.php" class="btn btn-primary btn-lg">Proceed to Checkout</a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<?php include 'includes/footer.php'; ?>