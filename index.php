<?php
session_start();

if (isset($_POST['login'])) {
    $name = trim($_POST['name']);
    if ($name !== '') {
        $_SESSION['user'] = $name;
        header("Location: index.php");
        exit;
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['user'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Вход</title>
        <style>
            body { font-family: Arial; display: flex; justify-content: center; margin-top: 100px; }
            form { background: #f4f4f4; padding: 30px; border-radius: 8px; }
            input { padding: 10px; width: 200px; margin-bottom: 10px; }
            button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
        </style>
    </head>
    <body>
        <form method="post">
            <h3>Вход в систему</h3>
            <input type="text" name="name" placeholder="Ваше имя" required>
            <br>
            <button type="submit" name="login">Войти</button>
        </form>
    </body>
    </html>
    <?php
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Список задач</title>
    <style>
        body { font-family: Arial; max-width: 600px; margin: 0 auto; padding: 20px; background: #f4f4f4; }
        .container { background: white; padding: 20px; border-radius: 8px; }
        .task { background: #e9ecef; padding: 10px; margin: 5px 0; border-radius: 4px; display: flex; justify-content: space-between; }
        .delete-btn { color: red; cursor: pointer; text-decoration: none; }
        input { padding: 10px; width: 70%; }
        button { padding: 10px 20px; background: #28a745; color: white; border: none; cursor: pointer; }
        nav { background: #007bff; color: white; padding: 10px; margin-bottom: 20px; border-radius: 4px; }
        nav a { color: white; float: right; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <nav>
        Привет, <?php echo $_SESSION['user']; ?>
        <a href="?logout=1">Выход</a>
    </nav>
    
    <h2>Мои задачи</h2>
    
    <input type="text" id="taskInput" placeholder="Новая задача...">
    <button onclick="addTask()">Добавить</button>
    
    <div id="tasksList" style="margin-top: 20px;"></div>
</div>

<script>
function loadTasks() {
    fetch("api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "get" })
    })
    .then(r => r.json())
    .then(data => {
        let html = '';
        if (data.tasks && data.tasks.length > 0) {
            data.tasks.forEach(task => {
                html += `<div class="task">
                    <span>${task.text}</span>
                    <span class="delete-btn" onclick="deleteTask(${task.id})">удалить</span>
                </div>`;
            });
        } else {
            html = '<p>Нет задач</p>';
        }
        document.getElementById('tasksList').innerHTML = html;
    });
}

function addTask() {
    let text = document.getElementById('taskInput').value;
    if (text === '') return;
    
    fetch("api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "add", text: text })
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success') {
            document.getElementById('taskInput').value = '';
            loadTasks();
        }
    });
}

function deleteTask(id) {
    fetch("api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "delete", id: id })
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success') {
            loadTasks();
        }
    });
}

loadTasks();
</script>

</body>
</html>