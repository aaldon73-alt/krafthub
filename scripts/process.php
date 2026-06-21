<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .result-card {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: none;
            border-radius: 15px;
        }
        .success-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card result-card">
                    <div class="card-body text-center p-5">
                        <div class="mb-4">
                            <span class="badge success-badge p-3">
                                <i class="fas fa-check-circle"></i> Login Successful
                            </span>
                        </div>
                        
                        <h2 class="card-title mb-4">Welcome!</h2>
                        
                        <div class="alert alert-info mb-4" role="alert">
                            <h5 class="alert-heading">Hello greatest designer,</h5>
                            <p class="mb-0">
                                <strong><?php echo htmlspecialchars($_POST['username'] ?? 'User'); ?></strong>
                            </p>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-3">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted">Username</small>
                                    <p class="mb-0"><strong><?php echo htmlspecialchars($_POST['username'] ?? 'N/A'); ?></strong></p>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted">Password Status</small>
                                    <p class="mb-0"><strong>✓ Verified</strong></p>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <a href="/" class="btn btn-primary me-2">
                            <i class=""></i> Home
                        </a>
                        <a href="/login.php" class="btn btn-outline-secondary">
                            <i class=""></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>