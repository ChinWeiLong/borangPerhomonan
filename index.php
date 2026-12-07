<?php
session_start();
require_once __DIR__ . '/db.php';

$mode = $_GET['mode'] ?? 'session';
if (!in_array($mode, ['session', 'cookie', 'mysql'])) {
    $mode = 'session';
}

if (isset($_GET['clear'])) {
    if ($mode === 'session') {
        unset($_SESSION['saved_session']);
    } elseif ($mode === 'cookie') {
        setcookie("cookie_data", "", time() - 3600, "/");
    } elseif ($mode === 'mysql') {
        $conn->query("TRUNCATE TABLE applications");
    }
    header("Location: index.php?mode=" . $mode);
    exit();
}

$mysqlResult = null;
if ($mode === 'mysql') {
    $mysqlResult = $conn->query("SELECT * FROM applications ORDER BY id DESC");
}

$cookieData = isset($_COOKIE['cookie_data']) ? json_decode($_COOKIE['cookie_data'], true) : null;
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
        
        <div class="btn-group w-100 mb-3 shadow-sm" role="group">
          <a href="?mode=session" class="btn <?= $mode === 'session' ? 'btn-primary' : 'btn-outline-primary bg-white' ?> fw-medium">Session</a>
          <a href="?mode=cookie" class="btn <?= $mode === 'cookie' ? 'btn-primary' : 'btn-outline-primary bg-white' ?> fw-medium">Cookie</a>
          <a href="?mode=mysql" class="btn <?= $mode === 'mysql' ? 'btn-primary' : 'btn-outline-primary bg-white' ?> fw-medium">MySQL</a>
        </div>

        <div class="card border-0 shadow-sm rounded-3 mb-4">
          <div class="card-header bg-primary text-white text-center py-3 rounded-top-3 border-0">
            <h4 class="mb-0 fw-semibold">Kamsis Application Form</h4>
            <small class="text-white-50">Active Storage: <?= strtoupper($mode) ?></small>
          </div>

          <div class="card-body p-4 bg-white rounded-bottom-3">
            <form action="proses.php" method="POST">
              <input type="hidden" name="mode" value="<?= htmlspecialchars($mode) ?>">
              
              <div class="mb-3">
                <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control <?= isset($_SESSION['error_name']) ? 'is-invalid' : '' ?>" placeholder="Enter your full name">
                <?php if (isset($_SESSION['error_name'])): ?>
                  <div class="invalid-feedback d-block"><?= $_SESSION['error_name']; unset($_SESSION['error_name']); ?></div>
                <?php endif; ?>
              </div>

              <div class="mb-3">
                <label class="form-label fw-medium">Matric No <span class="text-danger">*</span></label>
                <input type="text" name="matric" class="form-control <?= isset($_SESSION['error_matric']) ? 'is-invalid' : '' ?>" maxlength="12" placeholder="e.g. 18DIT25FXXXX">
                <?php if (isset($_SESSION['error_matric'])): ?>
                  <div class="invalid-feedback d-block"><?= $_SESSION['error_matric']; unset($_SESSION['error_matric']); ?></div>
                <?php endif; ?>
              </div>

              <div class="mb-3">
                <label class="form-label fw-medium">Phone Number <span class="text-danger">*</span></label>
                <input type="text" name="phone" class="form-control <?= isset($_SESSION['error_phone']) ? 'is-invalid' : '' ?>" placeholder="e.g. 0123456789">
                <?php if (isset($_SESSION['error_phone'])): ?>
                  <div class="invalid-feedback d-block"><?= $_SESSION['error_phone']; unset($_SESSION['error_phone']); ?></div>
                <?php endif; ?>
              </div>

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

              <button type="submit" class="btn btn-primary w-100 py-2 fw-medium">Save to <?= strtoupper($mode) ?></button>
            </form>

            <?php if (isset($_SESSION['db_error'])): ?>
              <div class="alert alert-danger mt-4 mb-0 border-0 shadow-sm">
                <?= $_SESSION['db_error']; unset($_SESSION['db_error']); ?>
              </div>
            <?php endif; ?>

            <?php if ($mode === 'session' && isset($_SESSION['saved_session'])): ?>
              <div class="alert alert-success mt-4 mb-0 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <h6 class="alert-heading fw-bold mb-0">Saved in SESSION</h6>
                  <a href="?mode=session&clear=1" class="btn btn-sm btn-outline-danger py-0">Clear</a>
                </div>
                <hr class="my-2">
                <p class="mb-1 small"><strong>Name:</strong> <?= htmlspecialchars($_SESSION['saved_session']['name']) ?></p>
                <p class="mb-1 small"><strong>Matric No:</strong> <?= htmlspecialchars($_SESSION['saved_session']['matric']) ?></p>
                <p class="mb-1 small"><strong>Phone Number:</strong> <?= htmlspecialchars($_SESSION['saved_session']['phone']) ?></p>
                <p class="mb-0 small"><strong>Room Type:</strong> <?= htmlspecialchars($_SESSION['saved_session']['room']) ?></p>
              </div>
            <?php endif; ?>

            <?php if ($mode === 'cookie' && $cookieData): ?>
              <div class="alert alert-info mt-4 mb-0 border-0 shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <h6 class="alert-heading fw-bold mb-0">Saved in COOKIE</h6>
                  <a href="?mode=cookie&clear=1" class="btn btn-sm btn-outline-danger py-0">Clear</a>
                </div>
                <hr class="my-2">
                <p class="mb-1 small"><strong>Name:</strong> <?= htmlspecialchars($cookieData['name']) ?></p>
                <p class="mb-1 small"><strong>Matric No:</strong> <?= htmlspecialchars($cookieData['matric']) ?></p>
                <p class="mb-1 small"><strong>Phone Number:</strong> <?= htmlspecialchars($cookieData['phone']) ?></p>
                <p class="mb-0 small"><strong>Room Type:</strong> <?= htmlspecialchars($cookieData['room']) ?></p>
              </div>
            <?php endif; ?>

          </div>
        </div>
      </div>
    </div>

    <?php if ($mode === 'mysql'): ?>
      <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
          <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
              <h5 class="mb-0 fw-semibold">Saved in MYSQL Database</h5>
              <a href="?mode=mysql&clear=1" class="btn btn-sm btn-outline-danger">Clear All</a>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                  <thead class="table-light">
                    <tr>
                      <th class="ps-4">#</th>
                      <th>Full Name</th>
                      <th>Matric No</th>
                      <th>Phone Number</th>
                      <th>Room Type</th>
                      <th>Applied Date</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if ($mysqlResult && $mysqlResult->num_rows > 0): ?>
                      <?php $no = 1; while ($row = $mysqlResult->fetch_assoc()): ?>
                        <tr>
                          <td class="ps-4"><?= $no++ ?></td>
                          <td><?= htmlspecialchars($row['full_name']) ?></td>
                          <td><?= htmlspecialchars($row['matric_no']) ?></td>
                          <td><?= htmlspecialchars($row['phone_no']) ?></td>
                          <td><span class="badge bg-primary"><?= htmlspecialchars($row['room_type']) ?></span></td>
                          <td class="small text-muted"><?= htmlspecialchars($row['created_at']) ?></td>
                        </tr>
                      <?php endwhile; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No records in MySQL database.</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>

  </div>

</body>
</html>
<?php $conn->close(); ?>
