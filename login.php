<?php
session_start();

// cookie params (improve security)
$params = session_get_cookie_params();
session_set_cookie_params([
  'lifetime' => $params['lifetime'],
  'path' => $params['path'],
  'domain' => $params['domain'],
  'secure' => isset($_SERVER['HTTPS']), // set true when using HTTPS
  'httponly' => true,
  'samesite' => 'Lax'
]);

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = $_POST['username'] ?? '';
  $pass = $_POST['password'] ?? '';

  // Basic input cleaning
  $user = trim($user);

  $stmt = $conn->prepare('SELECT id, password, role FROM users WHERE username = ?');
  $stmt->bind_param('s', $user);
  $stmt->execute();
  $res = $stmt->get_result();
  if ($row = $res->fetch_assoc()) {
    if (password_verify($pass, $row['password'])) {
      session_regenerate_id(true);
      $_SESSION['user_id'] = $row['id'];
      $_SESSION['role'] = $row['role'];
      $_SESSION['last_active'] = time();
      header('Location: dashboard.php');
      exit;
    }
  }
  $error = "Invalid credentials";
}
?>
<!doctype html>
<html>
<body>
<h2>Login</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
  Username: <input name="username" /><br/>
  Password: <input type="password" name="password" /><br/>
  <button type="submit">Login</button>
</form>
</body>
</html>
