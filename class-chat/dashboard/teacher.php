<?php
include("../config/db.php");
if ($_SESSION['role'] !== 'teacher') exit;

$teacher_id = $_SESSION['user_id'];

if ($_POST) {
  $name = $_POST['module_name'];
  $conn->query(
    "INSERT INTO modules (module_name, teacher_id)
     VALUES ('$name', $teacher_id)"
  );
}

$modules = $conn->query(
  "SELECT * FROM modules WHERE teacher_id=$teacher_id"
);
?>

<h2>My Modules</h2>

<form method="post">
  <input name="module_name" placeholder="New module">
  <button>Create</button>
</form>

<?php while($m=$modules->fetch_assoc()): ?>
  <p>
    <a href="../chat/chat.php?module=<?=$m['id']?>">
      <?=$m['module_name']?>
    </a>
  </p>
<?php endwhile; ?>
