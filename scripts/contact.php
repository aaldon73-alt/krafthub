<?php
$Name = trim($_POST['Name'] ?? '');
$Email = trim($_POST['Email'] ?? '');
$Message = trim($_POST['Message'] ?? '');

// Normalize names for display and export.
$displayName = htmlspecialchars($Name ?: 'Guest');
$safeName = preg_replace('/[^A-Za-z0-9_-]/', '_', $Name ?: 'contact');

// Ensure export directory exists.
$exportDir = __DIR__ . '/exports';
if (!is_dir($exportDir)) {
    mkdir($exportDir, 0777, true);
}

$timestamp = date('Ymd_His');
$filename = "contact_{$safeName}_{$timestamp}.xls";
$filePath = "$exportDir/$filename";

// Build Excel-compatible HTML content.
$excelContent = "<!DOCTYPE html>\n<html><head><meta charset=\"UTF-8\"></head><body>\n";
$excelContent .= "<table border=\"1\">\n";
$excelContent .= "<tr><th>Name</th><th>Email</th><th>Message</th></tr>\n";
$excelContent .= "<tr>";
$excelContent .= "<td>" . htmlspecialchars($Name) . "</td>";
$excelContent .= "<td>" . htmlspecialchars($Email) . "</td>";
$excelContent .= "<td>" . nl2br(htmlspecialchars($Message)) . "</td>";
$excelContent .= "</tr>\n";
$excelContent .= "</table>\n</body></html>";

file_put_contents($filePath, $excelContent);
$downloadPath = 'exports/' . rawurlencode($filename);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body text-center">
                        <h1 class="card-title text-success mb-4">
                            <i class="bi bi-check-circle-fill"></i> Message Sent!
                        </h1>
                        <p class="card-text lead">
                            Thank you for your message, <?php echo $displayName; ?>!
                        </p>
                        <p class="mb-3">Your submission has been saved and the Excel file is downloading.</p>
                        <a href="<?php echo $downloadPath; ?>" class="btn btn-success mb-3" download>
                            Download Excel file again
                        </a>
                        <div>
                          <a href="javascript:history.back()" class="btn btn-primary">
                              <i class="bi bi-arrow-left"></i> Go Back
                          </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto download the Excel file
        window.onload = function() {
            const link = document.createElement('a');
            link.href = '<?php echo $downloadPath; ?>';
            link.download = '<?php echo $filename; ?>';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        };
    </script>
</body>
</html>
