<?php
session_start();
require 'db.php';

// session timeout check (10 minutes)
if (!isset($_SESSION['user_id']) || (time() - ($_SESSION['last_active'] ?? 0)) > 600) {
  session_unset();
  session_destroy();
  header('Location: login.php');
  exit;
}
$_SESSION['last_active'] = time();

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if ($role === 'admin') {
  header('Location: admin.php');
  exit;
}

// fetch results for the student
$stmt = $conn->prepare('SELECT subject, marks FROM results WHERE user_id = ?');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html>
<html>
<body>
<h2>Your Results</h2>
<table border="1">
<tr><th>Subject</th><th>Marks</th></tr>
<?php while ($r = $res->fetch_assoc()) {
  echo "<tr><td>".htmlspecialchars($r['subject'])."</td><td>".(int)$r['marks']."</td></tr>";
} ?>
</table>
<a href="logout.php">Logout</a>
</body>
</html>
