<?php include 'includes/header.php'; ?>
<?php include 'includes/products-data.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">

<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$cartItems = [];
$subtotal = 0;

foreach ($cart as $productId => $quantity) {
    if (!isset($products[$productId])) {
        continue;
    }
    $product = $products[$productId];
    $product['quantity'] = $quantity;
    $product['total'] = $product['price'] * $quantity;
    $cartItems[] = $product;
    $subtotal += $product['total'];
}

$shipping = $subtotal > 0 ? 0 : 0;
$tax = $subtotal * 0.18;
$total = $subtotal + $shipping + $tax;
?>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-7">
            <form id="checkoutForm">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <h2 class="h4 fw-semibold mb-3">Payment Details</h2>
                        <div class="mb-4">
                            <label class="form-label d-block mb-2">Choose payment method</label>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="mobileMoney" value="mobile" checked>
                                <label class="form-check-label" for="mobileMoney">Mobile Money</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="paymentMethod" id="pesapal" value="pesapal">
                                <label class="form-check-label" for="pesapal">Pesapal</label>
                            </div>
                        </div>

                        <div class="card card-body mb-4 bg-light">
                            <div class="mb-3">
                                <label for="mobileNetwork" class="form-label">Mobile Money Network</label>
                                <select id="mobileNetwork" class="form-select">
                                    <option value="">Select network</option>
                                    <option value="mtn">MTN Mobile Money</option>
                                    <option value="airtel">Airtel Money</option>
                                    <option value="tigo">Tigo Cash</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="mobileNumber" class="form-label">Mobile Number</label>
                                <input id="mobileNumber" name="mobileNumber" type="tel" class="form-control" placeholder="Enter mobile money number">
                            </div>
                            <div class="mb-3">
                                <label for="mobileAccountName" class="form-label">Account Name</label>
                                <input id="mobileAccountName" name="mobileAccountName" type="text" class="form-control" placeholder="Account holder name">
                            </div>
                        </div>

                        <div class="card card-body bg-light">
                            <h3 class="h6 fw-semibold mb-3">Pesapal payment</h3>
                            <div class="mb-3">
                                <label for="pesapalEmail" class="form-label">Email Address</label>
                                <input id="pesapalEmail" name="pesapalEmail" type="email" class="form-control" placeholder="Enter your Pesapal email">
                            </div>
                            <div class="mb-3">
                                <label for="pesapalReference" class="form-label">Reference (optional)</label>
                                <input id="pesapalReference" name="pesapalReference" type="text" class="form-control" placeholder="Order reference">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h2 class="h4 fw-semibold mb-3">Shipping Information</h2>
                        <div class="mb-3">
                            <label for="fullName" class="form-label">Full Name</label>
                            <input id="fullName" name="fullName" type="text" class="form-control" placeholder="Enter your full name" required>
                        </div>
                        <div class="mb-3">
                            <label for="phoneNumber" class="form-label">Phone Number</label>
                            <input id="phoneNumber" name="phoneNumber" type="tel" class="form-control" placeholder="Enter your phone number" required>
                        </div>
                        <div class="mb-3">
                            <label for="deliveryAddress" class="form-label">Delivery Address</label>
                            <textarea id="deliveryAddress" name="deliveryAddress" class="form-control" rows="4" placeholder="Enter your delivery address" required></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Place Order</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h2 class="h4 fw-semibold mb-4">Order Summary</h2>
                    <?php if (empty($cartItems)): ?>
                        <div class="alert alert-info mb-0">Your cart is empty. Add products before checking out.</div>
                    <?php else: ?>
                        <ul class="list-group list-group-flush mb-4">
                            <?php foreach ($cartItems as $item): ?>
                                <li class="list-group-item px-0 py-3 d-flex justify-content-between align-items-start">
                                    <div>
                                        <h3 class="h6 mb-1"><?php echo htmlspecialchars($item['name']); ?></h3>
                                        <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                                    </div>
                                    <span class="fw-semibold">UGX <?php echo number_format($item['total']); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="mb-3 d-flex justify-content-between text-muted">
                            <span>Subtotal</span>
                            <span>UGX <?php echo number_format($subtotal); ?></span>
                        </div>
                        <div class="mb-3 d-flex justify-content-between text-muted">
                            <span>Shipping</span>
                            <span><?php echo $shipping === 0 ? 'Free' : 'UGX ' . number_format($shipping); ?></span>
                        </div>
                        <div class="mb-4 d-flex justify-content-between text-muted">
                            <span>Tax (18%)</span>
                            <span>UGX <?php echo number_format($tax, 2); ?></span>
                        </div>
                        <div class="border-top pt-3 d-flex justify-content-between align-items-center fw-semibold fs-5">
                            <span>Total</span>
                            <span>UGX <?php echo number_format($total, 2); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="orderSuccessModal" tabindex="-1" aria-labelledby="orderSuccessLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-sm">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title" id="orderSuccessLabel">Payment Received</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <p class="mb-3">A payment confirmation has been sent to your phone number or email address.</p>
                <p class="mb-0">Delivery will be made within 24 to 72 hours. Thank you for shopping with us!</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <a href="homepage.php" class="btn btn-primary w-100">Go to Homepage</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('checkoutForm').addEventListener('submit', function(event) {
        event.preventDefault();

        var paymentMethod = document.querySelector('input[name="paymentMethod"]:checked').value;
        var phoneNumber = document.getElementById('phoneNumber').value.trim();
        var pesapalEmail = document.getElementById('pesapalEmail').value.trim();

        if (!phoneNumber && !pesapalEmail) {
            alert('Please provide either a phone number or an email address for payment confirmation.');
            return;
        }

        var confirmationMessage = 'Confirmation has been sent to ' + (paymentMethod === 'mobile' ? phoneNumber : pesapalEmail) + '.';
        console.log(confirmationMessage);

        var orderModal = new bootstrap.Modal(document.getElementById('orderSuccessModal'));
        orderModal.show();
    });
</script>

<?php include 'includes/footer.php'; ?>