<?php
session_start();
include 'includes/header.php';
include 'includes/products-data.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">

<?php
if (isset($_GET['update']) && isset($_GET['id'])) {
    $productId = (int) $_GET['id'];

    if (isset($products[$productId]) && isset($_SESSION['cart'][$productId])) {
        if ($_GET['update'] === 'increment') {
            $_SESSION['cart'][$productId]++;
        } elseif ($_GET['update'] === 'decrement') {
            $_SESSION['cart'][$productId]--;
            if ($_SESSION['cart'][$productId] <= 0) {
                unset($_SESSION['cart'][$productId]);
            }
        }
    }

    header('Location: cart.php');
    exit;
}

if (isset($_GET['add'])) {
    $productId = (int) $_GET['add'];

    if (isset($products[$productId])) {
        if (!isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] = 0;
        }
        $_SESSION['cart'][$productId]++;
        header('Location: cart.php');
        exit;
    }
}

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
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><i class="fas fa-shopping-bag text-primary me-2"></i>Shopping Cart</h1>
            <p class="text-muted mb-0">Review your selected artworks before completing your order.</p>
        </div>
        <a href="products.php" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Continue Shopping
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h2 class="h5 fw-semibold mb-4">Cart Items</h2>
                    <?php if (empty($cartItems)): ?>
                        <div class="alert alert-info mb-0">Your cart is empty. Add items from the gallery to begin.</div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($cartItems as $item): ?>
                                <div class="list-group-item px-0 py-4">
                                    <div class="row align-items-center">
                                        <div class="col-sm-8 d-flex align-items-center gap-3">
                                            <div class="rounded-4 bg-secondary bg-opacity-10 text-secondary d-flex align-items-center justify-content-center" style="width: 76px; height: 76px;">
                                                <i class="fas fa-image fa-2x"></i>
                                            </div>
                                            <div>
                                                <h3 class="h6 mb-1"><?php echo htmlspecialchars($item['name']); ?></h3>
                                                <p class="mb-1 text-muted"><?php echo htmlspecialchars($item['description']); ?></p>
                                                <div class="d-flex align-items-center gap-2">
                                                    <a href="cart.php?update=decrement&id=<?php echo $item['id']; ?>" class="btn btn-outline-secondary btn-sm" aria-label="Decrease quantity">−</a>
                                                    <span class="btn btn-outline-secondary btn-sm disabled"><?php echo $item['quantity']; ?></span>
                                                    <a href="cart.php?update=increment&id=<?php echo $item['id']; ?>" class="btn btn-outline-secondary btn-sm" aria-label="Increase quantity">+</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 text-sm-end mt-3 mt-sm-0">
                                            <div class="fw-semibold">UGX <?php echo number_format($item['total']); ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h2 class="h5 fw-semibold mb-4">Order Summary</h2>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold">UGX <?php echo number_format($subtotal); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Shipping</span>
                        <span class="fw-semibold"><?php echo $shipping === 0 ? 'Free' : 'UGX ' . number_format($shipping); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-4">
                        <span class="text-muted">Tax (18%)</span>
                        <span class="fw-semibold">UGX <?php echo number_format($tax, 2); ?></span>
                    </div>

                    <div class="border-top pt-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center fw-semibold fs-5">
                            <span>Total</span>
                            <span>UGX <?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>

                    <a href="checkout.php" class="btn btn-primary w-100<?php echo empty($cartItems) ? ' disabled' : ''; ?>" role="button">
                        <i class="fas fa-lock me-2"></i>Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<?php include 'includes/footer.php'; ?>