<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | Chat App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #00c6ff, #0072ff); /* Background Gradient */
      font-family: 'Segoe UI', sans-serif;
    }

    .form-container {
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }

    .form-label {
      font-weight: bold;
      margin-bottom: 6px;
    }

    .form-control:focus {
      border-color: #0072ff;
      box-shadow: 0 0 0 0.15rem rgba(0, 114, 255, 0.25);
    }

    .btn-primary {
      background-color: #0072ff;
      border: none;
      font-weight: 600;
      border-radius: 25px;
      padding: 12px 0;
    }

    .btn-primary:hover {
      background-color: #005bb5;
    }

    .alert ul {
      margin-bottom: 0;
    }

    .text-center {
      color: #333;
    }

    .text-primary {
      color: #0072ff !important;
    }

    /* SweetAlert Styles */
    .swal2-popup {
      background-color: #0072ff !important;
    }
  </style>
</head>
<body>

  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="col-md-6 form-container">
      <h3 class="text-center text-primary mb-4"><i class="fas fa-user-plus"></i> Create Your Account</h3>

      <!-- Display error message if validation fails -->
      <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
          <ul>
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
              <li><?= esc($error) ?></li>
            <?php endforeach ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="<?= base_url('register/save') ?>" method="post" enctype="multipart/form-data" id="registerForm">
        <div class="mb-3">
          <label class="form-label">First Name</label>
          <input type="text" name="first_name" class="form-control" pattern="[A-Za-z]+" title="Only letters allowed" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Last Name</label>
          <input type="text" name="last_name" class="form-control" pattern="[A-Za-z]+" title="Only letters allowed" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Profile Photo</label>
          <input type="file" name="photo" accept="image/*" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control"
            pattern="(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}"
            title="At least 6 characters with letters and numbers"
            required>
        </div>
        <button class="btn btn-primary w-100">Register</button>

        <p class="text-center mt-3">
          Already have an account? 
          <a href="<?= site_url('login') ?>" class="text-decoration-none text-info">Log In now</a>
        </p>
      </form>
    </div>
  </div>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js"></script>
  <script>
    <?php if (session()->getFlashdata('success')): ?>
      Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '<?= session()->getFlashdata('success') ?>',
        confirmButtonColor: '#0072ff'
      });
    <?php endif; ?>
  </script>
</body>
</html>
