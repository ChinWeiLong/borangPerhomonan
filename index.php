<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kamsis Application Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .bg-orange {
      background-color: #fd7e14 !important;
    }
    .btn-orange {
      background-color: #fd7e14;
      border-color: #fd7e14;
      color: #fff;
    }
    .btn-orange:hover, .btn-orange:active {
      background-color: #e86b02 !important;
      border-color: #dc6502 !important;
      color: #fff !important;
    }
    .form-control:focus, .form-select:focus {
      border-color: #fd7e14;
      box-shadow: 0 0 0 0.25rem rgba(253, 126, 20, 0.25);
    }
  </style>
</head>
<body class="bg-light py-5">

  <div class="container" style="max-width: 480px;">
    <div class="card border-0 shadow-sm rounded-3">
      
      <div class="card-header bg-orange text-white text-center py-3 rounded-top-3 border-0">
        <h4 class="mb-0 fw-semibold">Kamsis Application Form</h4>
        <small class="text-white-50">Student Kamsis Registration</small>
      </div>

      <div class="card-body p-4 bg-white rounded-bottom-3">
        <form action="proses.php" method="POST">
          
          <!-- 1. Full Name -->
          <div class="mb-3">
            <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control <?= isset($_SESSION['error_name']) ? 'is-invalid' : '' ?>" placeholder="Enter your full name">
            <?php if (isset($_SESSION['error_name'])): ?>
              <div class="invalid-feedback d-block"><?= $_SESSION['error_name']; unset($_SESSION['error_name']); ?></div>
            <?php endif; ?>
          </div>

          <!-- 2. Matric No -->
          <div class="mb-3">
            <label class="form-label fw-medium">Matric No <span class="text-danger">*</span></label>
            <input type="text" name="matric" class="form-control <?= isset($_SESSION['error_matric']) ? 'is-invalid' : '' ?>" maxlength="12" placeholder="e.g. 18DIT25FXXXX">
            <?php if (isset($_SESSION['error_matric'])): ?>
              <div class="invalid-feedback d-block"><?= $_SESSION['error_matric']; unset($_SESSION['error_matric']); ?></div>
            <?php endif; ?>
          </div>

          <!-- 3. Phone Number -->
          <div class="mb-3">
            <label class="form-label fw-medium">Phone Number <span class="text-danger">*</span></label>
            <input type="text" name="phone" class="form-control <?= isset($_SESSION['error_phone']) ? 'is-invalid' : '' ?>" placeholder="e.g. 0123456789">
            <?php if (isset($_SESSION['error_phone'])): ?>
              <div class="invalid-feedback d-block"><?= $_SESSION['error_phone']; unset($_SESSION['error_phone']); ?></div>
            <?php endif; ?>
          </div>

          <!-- 4. Room Type -->
          <div class="mb-4">
            <label class="form-label fw-medium">Room Type <span class="text-danger">*</span></label>
            <select name="room" class="form-select <?= isset($_SESSION['error_room']) ? 'is-invalid' : '' ?>">
              <option value="" selected disabled>-- Select Room --</option>
              <option value="Double Room">Double Room (2 Persons)</option>
              <option value="Quad Room">Quad Room (4 Persons)</option>
            </select>
            <?php if (isset($_SESSION['error_room'])): ?>
              <div class="invalid-feedback d-block"><?= $_SESSION['error_room']; unset($_SESSION['error_room']); ?></div>
            <?php endif; ?>
          </div>

          <button type="submit" class="btn btn-orange w-100 py-2 fw-medium">Submit Application</button>
        </form>

        <!-- Show Session Data if Saved -->
        <?php if (isset($_SESSION['name'])): ?>
          <div class="alert alert-success mt-4 mb-0 border-0 shadow-sm">
            <h6 class="alert-heading fw-bold mb-2">Application Saved!</h6>
            <hr class="my-2">
            <p class="mb-1 small"><strong>Name:</strong> <?= htmlspecialchars($_SESSION['name']) ?></p>
            <p class="mb-1 small"><strong>Matric No:</strong> <?= htmlspecialchars($_SESSION['matric']) ?></p>
            <p class="mb-1 small"><strong>Phone Number:</strong> <?= htmlspecialchars($_SESSION['phone']) ?></p>
            <p class="mb-0 small"><strong>Room Type:</strong> <?= htmlspecialchars($_SESSION['room']) ?></p>
          </div>
        <?php endif; ?>

      </div>
    </div>
  </div>

</body>
</html>
