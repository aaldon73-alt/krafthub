
<!DOCTYPE html> <!-- This is the document type declaration. It tells the browser that this is an HTML5 document. -->

<html lang="en"> <!-- This is to indicate the language used in the document -->

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Art_By.AndrieuShaun </title>
    <!-- MDB icon -->
    <link rel="icon" href="./miaa.svg" type="image/x-icon" />
    <!-- Font Awesome -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    />
    <!-- Google Fonts Roboto -->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap"
    />
    <!-- MDB -->
    <link rel="stylesheet" href="css/mdb.min.css" />

<link rel="stylesheet" href="styles.css" />

<link rel="stylesheet" href="css/custom.css" />

</head>

<body>

<div class="container-fluid splash mb-5" style="height: 500px;"><!--this is the outer container-->

<div class="container mb-5">

<div class="container my-5"> <!-- Container with margin utility classes -->

<div class="row align-items-center gy-4"> <!-- Row with vertical spacing and center alignment -->

  <div class="col-6">
        <h1 class="display-5 fw-bold">Welcome, I am Andrew Shaun</h1>
    <p class="lead mb-3">Visual Artist | Illustrator | Creative Storyteller</p>
    <p class="mb-3">In every stroke I create—whether on canvas, digital screen, or public space— I explore identity, culture, and emotion through art.</p>
 

    <a href="#gallery" class="btn btn-primary btn-lg">Explore My Work →</a>
</div> 


<div class="col-6">
    <img src="./img/me.svg.png" alt="Andrew Shaun" class="img-fluid rounded shadow-lg" style="max-height: 420px; object-fit: cover;">
</div>

</div> <!-- End of row -->

</div>
</div>

<div class="container mb-5">
  <div class="row">
     <div class="col-4">
<iframe width="100%" height="240" src="https://www.youtube.com/shorts/VPAfMYNZA-Q" title="Windows User Tries MacBook, Is Shocked…" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
     </div>

<div class="col-4">
<div class="card custom-card">
  <div class="card-body">
    <h5 class="card-title">Art and Illustrations</h5>
    <p class="card-text">Here are the traditional and digital artworks I've created.</p>
       <a href="sales.php" class="btn btn-primary">Krafts</a>
  </div>

  <img src="./img/that.png" class="img-fluid"/>
</div>
        </div>

<div class="col-4">
<div class="card">
  <div class="card-body">
    <h5 class="card-title">3D Art</h5>
    <p class="card-text">View the 3D models and sculptures I've created.</p>
    <button type="button" class="btn btn-primary">View 3D Art</button>
  </div>

  <img src="./img/3d.svg.png" class="img-fluid"/>
</div>
        </div>

     

</div class="container mb-5">
 
<div class="container mb-5">
    <h2>Let us Work Together</h2>
    <p>
        Whether you're looking for a custom piece, collaboration, or creative direction,
        let us bring your vision to life.
    </p>
    </div>

<div class="container mb-5">
<div class="row">
     <div class="col-md-6">  

     <form method="POST" action="scripts/contact.php" id="contactForm">
  <!-- Name input -->
  <div class="form-outline mb-4" data-mdb-input-init>
    <input type="text" id="form4Example1" name="Name" class="form-control" required />
    <label class="form-label" for="form4Example1">Name</label>
  </div>

  <!-- Email input -->
  <div class="form-outline mb-4" data-mdb-input-init> 
    <input type="email" id="form4Example2" name="Email" class="form-control" required />
    <label class="form-label" for="form4Example2">Email address</label>
  </div>

  <!-- Message input -->
  <div class="form-outline mb-4" data-mdb-input-init>
    <textarea class="form-control" id="form4Example3" name="Message" rows="6" required></textarea>
    <label class="form-label" for="form4Example3">Message</label>
  </div>

  <!-- Checkbox -->
  <div class="form-check d-flex justify-content-center mb-4">
    <input class="form-check-input me-2" type="checkbox" value="" id="form4Example4" name="sendCopy" checked />
    <label class="form-check-label" for="form4Example4">
      Send me a copy of this message
    </label>
  </div>

  <!-- Submit button -->
  <button type="button" class="btn btn-primary btn-block mb-4" id="submitBtn" data-mdb-ripple-init>Send</button>
</form>

</div>  

<form>
  <!-- Email input -->
  <div class="form-outline mb-4" data-mdb-input-init>
    <input type="email" id="form1Example1" class="form-control" name="login-email" required />
    <label class="form-label" for="form1Example1">Email address</label>
  </div>

  <!-- Password input -->
  <div class="form-outline mb-4" data-mdb-input-init>
    <input type="password" id="form1Example2" class="form-control" name="login-password" required />
    <label class="form-label" for="form1Example2">Password</label>
  </div>

  <!-- 2 column grid layout for inline styling -->
  <div class="row mb-4">
    <div class="col d-flex justify-content-center">
      <!-- Checkbox -->
      <div class="form-check">
        <input class="form-check-input" type="checkbox" value="" id="form1Example3" checked />
        <label class="form-check-label" for="form1Example3"> Remember me </label>
      </div>
    </div>

    <div class="col">
      <!-- Simple link -->
      <a href="#!">Forgot password?</a>
    </div>
  </div>

  <!-- Submit button -->
  <button type="submit" class="btn btn-primary btn-block" data-mdb-ripple-init>Sign in</button>
</form>

      </div>
    </div>    

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmationModalLabel">Confirm Your Submission</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Please review your details:</p>
        <div id="modalDetails"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Edit</button>
        <button type="button" class="btn btn-primary" id="confirmSubmit">Confirm & Send</button>
      </div>
    </div>
  </div>
</div>



</div> 

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- MDB -->
<script type="text/javascript" src="js/mdb.min.js"></script>
<!-- Custom JS -->
<script>
document.getElementById('submitBtn').addEventListener('click', function() {
    const form = document.getElementById('contactForm');
    const name = form.Name.value.trim();
    const email = form.Email.value.trim();
    const message = form.Message.value.trim();
    
    // Validation
    if (!name) {
        alert('Please enter your name.');
        form.Name.focus();
        return;
    }
    if (!email) {
        alert('Please enter your email.');
        form.Email.focus();
        return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        alert('Please enter a valid email address.');
        form.Email.focus();
        return;
    }
    if (!message) {
        alert('Please enter your message.');
        form.Message.focus();
        return;
    }
    
    // Populate modal
    const details = `
        <strong>Name:</strong> ${name}<br>
        <strong>Email:</strong> ${email}<br>
        <strong>Message:</strong><br>${message.replace(/\n/g, '<br>')}<br>
        <strong>Send copy:</strong> ${form.sendCopy.checked ? 'Yes' : 'No'}
    `;
    document.getElementById('modalDetails').innerHTML = details;
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));
    modal.show();
});

document.getElementById('confirmSubmit').addEventListener('click', function() {
    document.getElementById('contactForm').submit();
});
</script>

</body>

</html>