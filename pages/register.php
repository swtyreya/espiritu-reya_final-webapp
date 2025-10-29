<?php
require_once __DIR__ . '/../includes/db.php';
session_start();

// If already logged in → go to dashboard
if (isset($_SESSION['user']) && !empty($_SESSION['user']['id'])) {
    $role = $_SESSION['user']['role'] ?? '';
    switch ($role) {
        case 'admin':
            header('Location: /iLoveVet/pages/dashboard_admin.php');
            break;
        case 'staff':
            header('Location: /iLoveVet/pages/dashboard_staff.php');
            break;
        default:
            header('Location: /iLoveVet/pages/dashboard_user.php');
    }
    exit;
}



$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['firstName']);
    $lastName = trim($_POST['lastName']);
    $midInitial = trim($_POST['midInitial']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $contact_number = trim($_POST['contact_number']);
    $house_no = trim($_POST['house_no']);
    $street = trim($_POST['street']);
    $barangay = trim($_POST['barangay']);
    $city = trim($_POST['city']);
    $province = trim($_POST['province']);

    if (!$firstName || !$lastName || !$email || !$password) {
        $errors[] = "Please fill in all required fields.";
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users 
                (firstName, lastName, midInitial, email, password, role, contact_number, house_no, street, barangay, city, province) 
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");

            $stmt->execute([
                $firstName,
                $lastName,
                $midInitial,
                $email,
                $hashedPassword,
                $role,
                $contact_number,
                $house_no,
                $street,
                $barangay,
                $city,
                $province
            ]);

            $success = true;
        } catch (Exception $e) {
            $errors[] = "Email already registered or an error occurred.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - iLoveVet</title>
<link rel="stylesheet" href="/iLoveVet/assets/css/auth.css">
</head>
<body>
<div class="auth-container">
  <div class="auth-card">
    <h2>🐾 iLoveVet — Register</h2>
    <p class="subtitle">Create your account to manage your pets with ease</p>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-error">
        <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
      </div>
    <?php elseif ($success): ?>
      <div class="alert alert-success">
        <p>✅ Registration successful. <a href="login.php">Login here</a>.</p>
      </div>
    <?php endif; ?>

    <form method="POST" class="form-grid">
      <div>
        <label>First Name *</label>
        <input type="text" name="firstName" required>
      </div>
      <div>
        <label>Middle Initial</label>
        <input type="text" name="midInitial" maxlength="1">
      </div>
      <div>
        <label>Last Name *</label>
        <input type="text" name="lastName" required>
      </div>
      <div>
        <label>Email *</label>
        <input type="email" name="email" required>
      </div>
      <div>
        <label>Password *</label>
        <input type="password" name="password" required>
      </div>
      <div>
        <label>Role *</label>
        <select name="role" required>
          <option value="user">User</option>
          <option value="staff">Staff</option>
          <!-- <option value="admin">Admin</option> -->
        </select>
      </div>
      <div>
        <label>Contact Number</label>
        <input type="text" name="contact_number">
      </div>
      <div>
        <label>House No.</label>
        <input type="text" name="house_no">
      </div>
      <div>
        <label>Street</label>
        <input type="text" name="street">
      </div>
      <div>
        <label>Barangay</label>
        <input type="text" name="barangay">
      </div>
      <div>
        <label>City</label>
        <input type="text" name="city">
      </div>
      <div>
        <label>Province</label>
        <input type="text" name="province">
      </div>
      <button type="submit" class="btn-primary">Register</button>
    </form>

    <p class="switch-link">Already have an account? 
      <a href="login.php">Login</a>
    </p>

  </div>
</div>
</body>
</html>
