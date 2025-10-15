<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  http_response_code(403);
  echo "Forbidden";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $subject = trim($_POST['subject']);
  $marks = (int)$_POST['marks'];

  // get user id
  $s = $conn->prepare('SELECT id FROM users WHERE username = ?');
  $s->bind_param('s', $username);
  $s->execute();
  $r = $s->get_result();
  if ($row = $r->fetch_assoc()) {
    $uid = $row['id'];
    $ins = $conn->prepare('INSERT INTO results (user_id, subject, marks) VALUES (?, ?, ?)');
    $ins->bind_param('isi', $uid, $subject, $marks);
    $ins->execute();
    $msg = "Result added";
  } else {
    $msg = "User not found";
  }
}
?>
<!doctype html>
<html>
<body>
<h2>Admin - Add Result</h2>
<?php if (!empty($msg)) echo "<p>$msg</p>"; ?>
<form method="post">
 Username: <input name="username" /><br/>
 Subject: <input name="subject" /><br/>
 Marks: <input name="marks" type="number" /><br/>
 <button type="submit">Add</button>
</form>
<a href="logout.php">Logout</a>
</body>
</html>
