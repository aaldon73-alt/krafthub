<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">


<div class="container py-5">
    <section class="py-5 text-center bg-light rounded-4 shadow-sm mb-5">
        <div class="py-5 px-4">
            <h1 class="display-5 fw-bold">Discover African Art</h1>
            <p class="lead text-muted">Paintings, sculptures, jewelry & more — handcrafted pieces that celebrate culture and creativity.</p>
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                <a href="products.php" class="btn btn-primary btn-lg px-4">Explore Gallery</a>
            </div>
        </div>
    </section>

    <section>
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h2 class="h3 mb-1">Featured Works</h2>
                <p class="text-muted mb-0">Handpicked art pieces you can buy today.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0">
                    <img src="/mdb/img/apex.jpg" class="card-img-top" alt="Abstract Painting" style="height: 220px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">Abstract Painting</h5>
                        <p class="card-text text-muted">UGX 250,000</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0">
                    <img src="jpg" class="card-img-top" alt="Wood Sculpture" style="height: 220px; object-fit: cover;">

                    
                    <div class="card-body">
                        <h5 class="card-title">Wood Sculpture</h5>
                        <p class="card-text text-muted">UGX 400,000</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card h-100 shadow-sm border-0">
                    <img src="/mdb/img/art2.jpg" class="card-img-top" alt="Jewelry" style="height: 220px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">Jewelry</h5>
                        <p class="card-text text-muted">UGX 150,000</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">images/sculpture.
                <div class="card h-100 shadow-sm border-0">
                    <img src="img/art2.jpg" class="card-img-top" alt="Sketch Drawings" style="height: 220px; object-fit: cover;">


                    <div class="card-body">
                        <h5 class="card-title">Sketch Drawings</h5>
                        <p class="card-text text-muted">UGX 800,000</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<?php include 'includes/footer.php'; ?>