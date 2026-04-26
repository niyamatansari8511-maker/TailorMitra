<?php
require_once 'config.php';

$msg = '';
$msg_type = 'info'; // success, danger, warning

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pin = trim($_POST['pin'] ?? '');

    // Validation
    if (empty($name) || empty($phone) || empty($pin)) {
        $msg = "All fields are required.";
        $msg_type = 'danger';
    } elseif (strlen($pin) != 4) {
        $msg = "PIN must be exactly 4 digits.";
        $msg_type = 'danger';
    } elseif (!ctype_digit($pin)) {
        $msg = "PIN must contain only digits (0-9).";
        $msg_type = 'danger';
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $msg = "Phone number must be 10 digits (only numbers).";
        $msg_type = 'danger';
    } else {
        // Check if phone already registered
        $check = $conn->prepare("SELECT id FROM tailors WHERE phone = ?");
        $check->bind_param("s", $phone);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $msg = "This phone number is already registered. Please login.";
            $msg_type = 'warning';
        } else {
            // Insert new tailor
            $stmt = $conn->prepare("INSERT INTO tailors (name, phone, pin_code) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $phone, $pin);
            if ($stmt->execute()) {
                $msg = "Registration successful! <a href='index.php' class='alert-link'>Click here to login</a>";
                $msg_type = 'success';
                // Optionally clear form fields with JavaScript (not required)
            } else {
                $msg = "Database error: " . $stmt->error;
                $msg_type = 'danger';
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tailor Registration - TailorMitra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .card { border-radius: 20px; border: none; }
        .btn-success { background: #28a745; border: none; border-radius: 40px; padding: 10px; }
        .btn-success:hover { background: #218838; }
    </style>
</head>
<body class="d-flex align-items-center">
<div class="container">
    <div class="card col-md-5 mx-auto shadow p-4">
        <div class="text-center mb-3">
            <i class="fas fa-tshirt fa-3x text-success"></i>
            <h3 class="mt-2">Tailor Registration</h3>
            <p class="text-muted">Create your account to start working</p>
        </div>
        <?php if ($msg): ?>
            <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $msg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g., Ramesh Kumar" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control" placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10" required>
            </div>
            <div class="mb-3">
                <label class="form-label">4-digit PIN</label>
                <input type="password" name="pin" class="form-control" placeholder="e.g., 1234" pattern="[0-9]{4}" maxlength="4" required>
                <small class="text-muted">Use this PIN to login later. Keep it safe.</small>
            </div>
            <button type="submit" class="btn btn-success w-100">Register</button>
            <div class="text-center mt-3">
                <a href="index.php" class="text-decoration-none">← Back to Login</a>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a1e1d1f1c1.js" crossorigin="anonymous"></script>
</body>
</html>