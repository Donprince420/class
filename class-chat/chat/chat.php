<?php
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$module_id = $_GET['module'] ?? 0;


if($_SESSION['role']=='teacher'){
    $modules = $conn->query("SELECT * FROM modules WHERE teacher_id=$user_id");
} else {
    $modules = $conn->query("SELECT * FROM modules");
}

$mod = $conn->query("SELECT module_name FROM modules WHERE id=$module_id")->fetch_assoc();
$current_module_name = $mod['module_name'] ?? "Select module";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Class Chat</title>
    <link rel="stylesheet" href="../assets/style.css">
    
</head>
<body class="dark">

<div class="app">

   
    <div class="sidebar">
        <h2 class="logo">GREEN CLASS NIT</h2>
        
        <?php while($m = $modules->fetch_assoc()): ?>
        <a href="chat.php?module=<?= $m['id'] ?>" style="text-decoration:none;color:inherit">
            <div class="module <?= $m['id']==$module_id?'active':'' ?>">
                <?= htmlspecialchars($m['module_name']) ?>
                <?php if($_SESSION['role'] != 'teacher'): ?>
                    
                <?php endif; ?>
            </div>
        </a>
        <?php endwhile; ?>
    </div>

    
    <div class="chat-area">

        <div class="chat-header">
            <?= htmlspecialchars($current_module_name) ?>
        </div>

        <div class="messages" id="messages"></div>

        <!-- INPUT -->
        <form class="chat-input" id="chatForm" enctype="multipart/form-data">
            <input type="text" name="message" placeholder="Type a message">
            <input type="file" name="file" id="file" hidden>
            <label for="file">📎</label>
            <button>➤</button>
        </form>

    </div>
</div>

<script>
const moduleId = <?= (int)$module_id ?>;

function loadMessages() {
    fetch("fetch_messages.php?module=" + moduleId)
        .then(res => res.text())
        .then(data => {
            document.getElementById("messages").innerHTML = data;
            document.getElementById("messages").scrollTop =
                document.getElementById("messages").scrollHeight;
        });
}

setInterval(loadMessages, 1000);
loadMessages();

document.getElementById("chatForm").onsubmit = function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch("send_message.php?module=" + moduleId, {
        method: "POST",
        body: formData
    }).then(() => {
        this.reset();
        loadMessages();
    });
};
</script>

</body>
</html>
