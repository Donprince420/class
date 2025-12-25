<?php
include("../config/db.php");

$user_id = $_SESSION['user_id'];
$module_id = $_GET['module'];

$res = $conn->query(
    "SELECT * FROM messages WHERE module_id=$module_id ORDER BY id ASC"
);

while ($m = $res->fetch_assoc()):
?>
<div class="message <?= $m['sender_id']==$user_id?'sent':'received' ?>">
    <?php if ($m['message']): ?>
        <div><?= htmlspecialchars($m['message']) ?></div>
    <?php endif; ?>

    <?php if ($m['file']): 
        $ext = pathinfo($m['file'], PATHINFO_EXTENSION);
        if(in_array(strtolower($ext), ['jpg','jpeg','png','gif'])): ?>
            <img src="../uploads/<?= $m['file'] ?>" alt="Image">
        <?php else: ?>
            <a href="../uploads/<?= $m['file'] ?>" target="_blank" class="file-link">📎 File</a>
        <?php endif; ?>
    <?php endif; ?>

    <div class="meta">
        <?= date("H:i", strtotime($m['created_at'])) ?>
        <?php if($m['sender_id']==$user_id): ?>
            <span class="ticks seen">✔✔</span>
        <?php endif; ?>
    </div>
</div>
<?php endwhile; ?>
