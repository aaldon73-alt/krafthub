<?php include 'includes/header.php'; ?>
<?php include 'includes/products-data.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">

<div class="container py-5">
    <h2 class="text-center mb-5 display-4 fw-bold">Collection</h2>
    
    <div class="row g-4">
        <?php foreach($products as $p): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0 transition">
                <img src="<?php echo $p['image']; ?>" class="card-img-top" alt="<?php echo $p['name']; ?>" style="height: 250px; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold"><?php echo $p['name']; ?></h5>
                    <p class="card-text text-muted flex-grow-1"><?php echo $p['description']; ?></p>
                    <p class="mb-3 fw-semibold">UGX <?php echo number_format($p['price']); ?></p>
                    <a href="cart.php?add=<?php echo $p['id']; ?>" class="btn btn-primary btn-sm w-100">Add to Cart</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<?php include 'includes/footer.php'; ?>