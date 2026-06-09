<?php
// ─── Teste de conexão com MySQL ───────────────────────────────
$host     = 'mysql_db';   // nome do container no docker-compose
$db       = 'meu_banco';
$user     = 'dev';
$pass     = 'dev123';
$charset  = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $status = "<span style='color:#2ecc71'>✅ MySQL conectado com sucesso!</span>";
} catch (\PDOException $e) {
    $status = "<span style='color:#e74c3c'>❌ Erro MySQL: " . $e->getMessage() . "</span>";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ambiente PHP Docker</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; background: #f5f5f5; }
        h1   { color: #2c3e50; }
        .card { background: #fff; border-radius: 8px; padding: 20px; margin: 20px 0; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
        .info { font-size: 15px; line-height: 1.8; }
        .badge { display: inline-block; background: #3498db; color: #fff; padding: 2px 10px; border-radius: 12px; font-size: 13px; margin: 2px; }
    </style>
</head>
<body>
    <h1>🐳 Ambiente Docker PHP</h1>

    <div class="card">
        <h2>Status</h2>
        <p class="info">
            🟢 <strong>PHP:</strong> <?= phpversion() ?><br>
            🟢 <strong>Apache:</strong> <?= $_SERVER['SERVER_SOFTWARE'] ?><br>
            🔌 <strong>MySQL:</strong> <?= $status ?>
        </p>
    </div>

    <div class="card">
        <h2>Extensões PHP carregadas</h2>
        <?php foreach (['pdo_mysql','mysqli','gd','zip','mbstring','curl','xml','bcmath','opcache','intl','redis'] as $ext): ?>
            <span class="badge" style="background:<?= extension_loaded($ext) ? '#27ae60' : '#e74c3c' ?>">
                <?= $ext ?> <?= extension_loaded($ext) ? '✓' : '✗' ?>
            </span>
        <?php endforeach; ?>
    </div>

    <div class="card">
        <h2>Conexão MySQL (via PDO)</h2>
        <p><strong>Host:</strong> mysql_db:3306<br>
           <strong>Banco:</strong> meu_banco<br>
           <strong>Usuário:</strong> dev</p>
    </div>

    <p style="color:#999;font-size:12px">Para ver detalhes técnicos completos: <a href="phpinfo.php">phpinfo()</a></p>
</body>
</html>
