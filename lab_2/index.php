<?php
// --- Identidade do Estudante ---
$studentName = "Guylherme Ivanildo Miguel (Gilite)";
$studentRM   = "562374";

// --- Database connection (Ajustado para os nomes dos containers do Lab) ---
$host = getenv('DB_HOST') ?: 'db-mysql'; // Nome do container do MySQL
$db   = getenv('DB_NAME') ?: 'checkpoint_db';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: 'fiap_root';

$error = null;
$pdo   = null;

// Tentativa de conexão com retry simples
for ($i = 0; $i < 3; $i++) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        break; 
    } catch (PDOException $e) {
        if ($i == 2) $error = 'Erro de Conexão: Verifique se o container "db-mysql" está rodando na rede "fiap-lab2-net".';
        sleep(1);
    }
}

// --- SQL para criação da tabela automática (Facilita sua vida no Lab) ---
if ($pdo) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS tasks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT,
        status ENUM('pending', 'done') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
}

// --- Actions (Create, Toggle, Delete) ---
if ($pdo && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if ($title !== '') {
            $stmt = $pdo->prepare('INSERT INTO tasks (title, description) VALUES (?, ?)');
            $stmt->execute([$title, $description]);
        }
    } elseif ($action === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("UPDATE tasks SET status = IF(status = 'pending', 'done', 'pending') WHERE id = ?");
        $stmt->execute([$id]);
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = ?');
        $stmt->execute([$id]);
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

$tasks = $pdo ? $pdo->query('SELECT * FROM tasks ORDER BY created_at DESC')->fetchAll() : [];
$pending = count(array_filter($tasks, fn($t) => $t['status'] === 'pending'));
$done = count($tasks) - $pending;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FIAP CP1 - Task Manager</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    /* Reaproveitando seu estilo excelente com um toque extra de espaçamento */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root { --bg: #0a0a0c; --surface: #16161a; --border: #2d2d33; --text: #f0f0f2; --accent: #6366f1; --done: #10b981; --radius: 12px; }
    body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); padding: 40px 20px; }
    .container { max-width: 600px; margin: 0 auto; }
    .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 1px solid var(--border); padding-bottom: 15px; }
    .stats { font-size: 0.85rem; display: flex; gap: 15px; color: #888; }
    .error-banner { background: #450a0a; border: 1px solid #991b1b; color: #f87171; padding: 15px; border-radius: var(--radius); margin-bottom: 20px; }
    .form-card { background: var(--surface); border: 1px solid var(--border); padding: 25px; border-radius: var(--radius); margin-bottom: 30px; }
    input, textarea { width: 100%; background: #000; border: 1px solid var(--border); border-radius: 8px; color: #fff; padding: 12px; margin: 10px 0; outline: none; }
    input:focus { border-color: var(--accent); }
    .btn-primary { background: var(--accent); color: white; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; width: 100%; font-weight: 600; }
    .task-item { background: var(--surface); border: 1px solid var(--border); padding: 15px; border-radius: var(--radius); margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; }
    .task-item.done { border-color: var(--done); opacity: 0.6; }
    .footer-info { text-align: center; margin-top: 40px; font-size: 0.75rem; color: #555; }
    .badge { background: var(--accent); padding: 2px 8px; border-radius: 4px; color: #fff; font-size: 0.7rem; }
  </style>
</head>
<body>
<div class="container">
  <div class="header">
    <div>
        <h1>Tasks <span class="badge">CP1 - Lab 2</span></h1>
    </div>
    <div class="stats">
      <span>Pendente: <?= $pending ?></span>
      <span>Concluída: <?= $done ?></span>
    </div>
  </div>

  <?php if ($error): ?>
    <div class="error-banner"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="form-card">
    <form method="POST">
      <input type="hidden" name="action" value="create">
      <input type="text" name="title" placeholder="Título da tarefa..." required>
      <textarea name="description" placeholder="Descrição opcional..."></textarea>
      <button type="submit" class="btn-primary">Adicionar Task</button>
    </form>
  </div>

  <div class="task-list">
    <?php foreach ($tasks as $task): $isDone = $task['status'] === 'done'; ?>
      <div class="task-item <?= $isDone ? 'done' : '' ?>">
        <div>
          <strong style="<?= $isDone ? 'text-decoration:line-through' : '' ?>"><?= htmlspecialchars($task['title']) ?></strong>
          <p style="font-size:0.8rem; color:#888"><?= htmlspecialchars($task['description']) ?></p>
        </div>
        <div style="display:flex; gap:10px">
            <form method="POST"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" value="<?= $task['id'] ?>"><button type="submit" style="background:none; border:none; cursor:pointer; color:<?= $isDone ? 'var(--done)' : '#555' ?>">✔</button></form>
            <form method="POST" onsubmit="return confirm('Apagar?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $task['id'] ?>"><button type="submit" style="background:none; border:none; cursor:pointer; color:#f87171">✖</button></form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="footer-info">
      <p>Desenvolvido por: <strong><?= $studentName ?></strong></p>
      <p>RM: <?= $studentRM ?> | FIAP 2026</p>
  </div>
</div>
</body>
</html>