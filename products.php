<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">

<div class="container py-5">
    <h2 class="text-center mb-5 display-4 fw-bold">Collection</h2>
    
    <div class="row g-4">
        <?php
        $products = [
            ["id"=>1,"name"=>"Painting","price"=>200000,"image"=>"img/apex.jpg"],
            ["id"=>2,"name"=>"Sculpture","price"=>350000,"image"=>"img/sculpture.jpg"],
            ["id"=>3,"name"=>"Jewelry","price"=>80000,"image"=>"img/jewelry.jpg"]
        ];

        foreach($products as $p){
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0 transition">
                <?php if($p['name'] === 'Painting'): ?>
                    <a href="cart.php?add=<?php echo $p['id']; ?>">
                        <img src="<?php echo $p['image']; ?>" class="card-img-top" alt="<?php echo $p['name']; ?>" style="height: 250px; object-fit: cover;">
                    </a>
                <?php else: ?>
                    <img src="<?php echo $p['image']; ?>" class="card-img-top" alt="<?php echo $p['name']; ?>" style="height: 250px; object-fit: cover;">
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold"><?php echo $p['name']; ?></h5>
                    <p class="card-text text-muted flex-grow-1">UGX <span class="text-dark fw-bold"><?php echo number_format($p['price']); ?></span></p>
                    <a href="cart.php?add=<?php echo $p['id']; ?>" class="btn btn-primary btn-sm w-100">Add to Cart</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<?php include 'includes/footer.php'; ?>