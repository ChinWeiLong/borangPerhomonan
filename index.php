<?php
session_start();

// Get active storage mode from URL
$mode = $_GET['mode'] ?? 'session';
if (!in_array($mode, ['session', 'cookie', 'mysql'])) {
    $mode = 'session';
}

$savedData = null;

// Retrieve saved data based on active mode
if ($mode === 'session') {
    if (isset($_SESSION['saved_session'])) {
        $savedData = $_SESSION['saved_session'];
    }
} elseif ($mode === 'cookie') {
    if (isset($_COOKIE['cookie_data'])) {
        $decoded = json_decode($_COOKIE['cookie_data'], true);
        if (is_array($decoded)) {
            $savedData = $decoded;
        }
    }
} elseif ($mode === 'mysql') {
    // Connect to MySQL and initialize database
    $conn = new mysqli("localhost", "root", "");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->query("CREATE DATABASE IF NOT EXISTS kamsis_db");
    $conn->select_db("kamsis_db");
    $conn->query("CREATE TABLE IF NOT EXISTS applications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        matric_no VARCHAR(12) NOT NULL,
        ic_no VARCHAR(12) NOT NULL,
        phone_no VARCHAR(20) NOT NULL,
        email VARCHAR(100) NOT NULL,
        room_type VARCHAR(50) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Fetch the single existing record
    $result = $conn->query("SELECT * FROM applications LIMIT 1");
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $savedData = [
            'name'   => $row['full_name'],
            'matric' => $row['matric_no'],
            'ic'     => $row['ic_no'],
            'phone'  => $row['phone_no'],
            'email'  => $row['email'],
            'room'   => $row['room_type']
        ];
    }
    $conn->close();
}

// Pre-fill form with saved data or empty defaults
$formData = $savedData ?? [
    'name'   => '',
    'matric' => '',
    'ic'     => '',
    'phone'  => '',
    'email'  => '',
    'room'   => ''
];

// Keep user input if validation failed
if (isset($_SESSION['old_input'])) {
    $formData = $_SESSION['old_input'];
    unset($_SESSION['old_input']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kamsis Application Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-7 col-lg-5">
        
        <!-- Storage mode switch buttons -->
        <div class="btn-group w-100 mb-3 shadow-sm" role="group">
          <a href="?mode=session" class="btn <?= $mode === 'session' ? 'btn-primary' : 'btn-outline-primary bg-white' ?> fw-medium">Session</a>
          <a href="?mode=cookie" class="btn <?= $mode === 'cookie' ? 'btn-primary' : 'btn-outline-primary bg-white' ?> fw-medium">Cookies</a>
          <a href="?mode=mysql" class="btn <?= $mode === 'mysql' ? 'btn-primary' : 'btn-outline-primary bg-white' ?> fw-medium">MySQL</a>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
          <div class="card-header bg-primary text-white text-center py-3 rounded-top-3 border-0">
            <h4 class="mb-0 fw-semibold">Kamsis Application Form</h4>
            <small class="text-white-50">Active Storage: <?= strtoupper($mode) ?></small>
          </div>

          <div class="card-body p-4 bg-white rounded-bottom-3">
            <!-- Display success or database error alerts -->
            <?php if (isset($_SESSION['success_msg'])): ?>
              <div class="alert alert-success border-0 shadow-sm">
                <?= $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?>
              </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['db_error'])): ?>
              <div class="alert alert-danger border-0 shadow-sm">
                <?= $_SESSION['db_error']; unset($_SESSION['db_error']); ?>
              </div>
            <?php endif; ?>

            <!-- Application form -->
            <form action="proses.php" method="POST">
              <input type="hidden" name="mode" value="<?= htmlspecialchars($mode) ?>">
              
              <!-- Name -->
              <div class="mb-3">
                <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="name" value="<?= htmlspecialchars($formData['name']) ?>" class="form-control <?= isset($_SESSION['error_name']) ? 'is-invalid' : '' ?>" placeholder="Enter your full name">
                <?php if (isset($_SESSION['error_name'])): ?>
                  <div class="invalid-feedback d-block"><?= $_SESSION['error_name']; unset($_SESSION['error_name']); ?></div>
                <?php endif; ?>
              </div>

              <!-- Matric No -->
              <div class="mb-3">
                <label class="form-label fw-medium">Matric No <span class="text-danger">*</span></label>
                <input type="text" name="matric" value="<?= htmlspecialchars($formData['matric']) ?>" class="form-control <?= isset($_SESSION['error_matric']) ? 'is-invalid' : '' ?>" maxlength="12" placeholder="e.g. 18DIT25FXXXX">
                <?php if (isset($_SESSION['error_matric'])): ?>
                  <div class="invalid-feedback d-block"><?= $_SESSION['error_matric']; unset($_SESSION['error_matric']); ?></div>
                <?php endif; ?>
              </div>

              <!-- IC Number -->
              <div class="mb-3">
                <label class="form-label fw-medium">IC Number <span class="text-danger">*</span></label>
                <input type="text" name="ic" value="<?= htmlspecialchars($formData['ic']) ?>" class="form-control <?= isset($_SESSION['error_ic']) ? 'is-invalid' : '' ?>" maxlength="12" placeholder="e.g. 050101021234">
                <?php if (isset($_SESSION['error_ic'])): ?>
                  <div class="invalid-feedback d-block"><?= $_SESSION['error_ic']; unset($_SESSION['error_ic']); ?></div>
                <?php endif; ?>
              </div>

              <!-- Phone Number -->
              <div class="mb-3">
                <label class="form-label fw-medium">Phone Number <span class="text-danger">*</span></label>
                <input type="text" name="phone" value="<?= htmlspecialchars($formData['phone']) ?>" class="form-control <?= isset($_SESSION['error_phone']) ? 'is-invalid' : '' ?>" placeholder="e.g. 0123456789">
                <?php if (isset($_SESSION['error_phone'])): ?>
                  <div class="invalid-feedback d-block"><?= $_SESSION['error_phone']; unset($_SESSION['error_phone']); ?></div>
                <?php endif; ?>
              </div>

              <!-- Email -->
              <div class="mb-3">
                <label class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                <input type="text" name="email" value="<?= htmlspecialchars($formData['email']) ?>" class="form-control <?= isset($_SESSION['error_email']) ? 'is-invalid' : '' ?>" placeholder="e.g. student@example.com">
                <?php if (isset($_SESSION['error_email'])): ?>
                  <div class="invalid-feedback d-block"><?= $_SESSION['error_email']; unset($_SESSION['error_email']); ?></div>
                <?php endif; ?>
              </div>

              <!-- Room Type -->
              <div class="mb-4">
                <label class="form-label fw-medium">Room Type <span class="text-danger">*</span></label>
                <select name="room" class="form-select <?= isset($_SESSION['error_room']) ? 'is-invalid' : '' ?>">
                  <option value="" disabled <?= empty($formData['room']) ? 'selected' : '' ?>>-- Select Room --</option>
                  <option value="Double Room" <?= $formData['room'] === 'Double Room' ? 'selected' : '' ?>>Double Room (2 Persons)</option>
                  <option value="Quad Room" <?= $formData['room'] === 'Quad Room' ? 'selected' : '' ?>>Quad Room (4 Persons)</option>
                </select>
                <?php if (isset($_SESSION['error_room'])): ?>
                  <div class="invalid-feedback d-block"><?= $_SESSION['error_room']; unset($_SESSION['error_room']); ?></div>
                <?php endif; ?>
              </div>

              <button type="submit" class="btn btn-primary w-100 py-2 fw-medium">Save to <?= strtoupper($mode) ?></button>
            </form>

            <!-- Output box showing saved data -->
            <?php if ($savedData): ?>
              <div class="alert <?= $mode === 'session' ? 'alert-success' : ($mode === 'cookie' ? 'alert-info' : 'alert-warning') ?> mt-4 mb-0 border-0 shadow-sm">
                <h6 class="alert-heading fw-bold mb-2">Saved in <?= strtoupper($mode) ?></h6>
                <hr class="my-2">
                <p class="mb-1 small"><strong>Name:</strong> <?= htmlspecialchars($savedData['name']) ?></p>
                <p class="mb-1 small"><strong>Matric No:</strong> <?= htmlspecialchars($savedData['matric']) ?></p>
                <p class="mb-1 small"><strong>IC Number:</strong> <?= htmlspecialchars($savedData['ic']) ?></p>
                <p class="mb-1 small"><strong>Phone Number:</strong> <?= htmlspecialchars($savedData['phone']) ?></p>
                <p class="mb-1 small"><strong>Email:</strong> <?= htmlspecialchars($savedData['email']) ?></p>
                <p class="mb-0 small"><strong>Room Type:</strong> <?= htmlspecialchars($savedData['room']) ?></p>
              </div>
            <?php endif; ?>

          </div>
        </div>

      </div>
    </div>
  </div>

</body>
</html>
