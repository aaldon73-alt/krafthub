<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Krafthub Gallery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/kstyle.css">
</head>
<body>

<header class="bg-dark text-white py-3">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
        <div>
            <h1 class="h3 mb-1">Krafthub</h1>
            <p class="mb-0 text-muted">African art, craft, and culture</p>
        </div>
        <nav class="nav">
            <a class="nav-link text-white" href="homepage.php">Home</a>
            <a class="nav-link text-white" href="products.php">Products</a>
            <a class="nav-link text-white" href="cart.php">Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a>
        </nav>
    </div>
</header>

<?php include 'includes/header.php'; ?>

<main class="container py-5">
    <section class="hero rounded-4 p-5 text-center text-white mb-5" style="background: linear-gradient(135deg, #3b2b70 0%, #8c4f8f 100%);">
        <div class="py-5">
            <h2 class="display-5 fw-bold mb-3">Discover African Art</h2>
            <p class="lead mb-4">Paintings, sculptures, jewelry & more — curated handmade works that celebrate tradition and creativity.</p>
            <a href="products.php" class="btn btn-light btn-lg">Explore Collection</a>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>

<footer class="bg-light text-center py-4 mt-4">
    <p class="mb-0 text-muted">© 2026 Krafthub Gallery</p>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>