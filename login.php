<?php
session_start();

$error = '';
$success = false;
$name = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['userName'] ?? '');
    $phone = trim($_POST['userPhone'] ?? '');
    
    if (!empty($name) && !empty($phone)) {
        // Set PHP session just to show PHP functionality
        $_SESSION['ht_user'] = [
            'name' => $name,
            'phone' => $phone,
            'loginDate' => date('Y-m-d\TH:i:s\Z')
        ];
        $success = true;
    } else {
        $error = 'Please enter both name and phone number.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no" />
  <title>Login — Habit Tracker</title>
  <link rel="stylesheet" href="css/styles.css?v=2" />
</head>
<body class="login-page">
  <div class="login-container fade-in">
    <div class="login-card">
      <div class="login-header">
        <div class="login-logo">✨</div>
        <h1>Welcome Back!</h1>
        <p>Login to track your progress and build better habits.</p>
      </div>
      
      <?php if ($error): ?>
      <div style="color: #ef4444; margin-bottom: 15px; text-align: center; font-size: 0.9em;">
          <?php echo htmlspecialchars($error); ?>
      </div>
      <?php endif; ?>

      <form id="loginForm" class="login-form" method="POST" action="login.php">
        <div class="form-group">
          <label for="userName">Full Name</label>
          <input type="text" id="userName" name="userName" placeholder="Enter your name" required maxlength="30" value="<?php echo htmlspecialchars($name); ?>" />
        </div>
        
        <div class="form-group">
          <label for="userPhone">Phone Number</label>
          <input type="tel" id="userPhone" name="userPhone" placeholder="Enter phone number" required maxlength="15" value="<?php echo htmlspecialchars($phone); ?>" />
        </div>
        
        <button type="submit" class="btn btn-primary btn-block">Get Started</button>
      </form>
      
      <p class="login-footer">Your data is saved locally for your privacy.</p>
    </div>
  </div>

  <script src="js/storage.js?v=2"></script>
  <script src="js/auth.js?v=2"></script>
  
  <?php if ($success): ?>
  <script>
    // Sync PHP session to localStorage so existing JS works seamlessly
    const user = <?php echo json_encode($_SESSION['ht_user']); ?>;
    saveUser(user);
    window.location.href = 'index.html';
  </script>
  <?php endif; ?>
</body>
</html>
