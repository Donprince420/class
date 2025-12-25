<?php
include("../config/db.php");
if ($_SESSION['role'] !== 'student') exit;

$student_id = $_SESSION['user_id'];

$modules = $conn->query("
  SELECT modules.*
  FROM modules
  JOIN enrollments ON modules.id=enrollments.module_id
  WHERE enrollments.student_id=$student_id
");
?>

<h2>My Modules</h2>

<?php while($m=$modules->fetch_assoc()): ?>
  <p>
    <a href="../chat/chat.php?module=<?=$m['id']?>">
      <?=$m['module_name']?>
    </a>
  </p>
<?php endwhile; ?>
