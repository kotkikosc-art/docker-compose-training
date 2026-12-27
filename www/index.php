<?php
declare(strict_types=1);
function people(string $source): array {
    try {
        if ($source === 'MySQL') {
            $db = new mysqli('db', 'user', getenv('MYSQL_PASSWORD'), 'myDb');
            $db->set_charset('utf8mb4');
            return $db->query('SELECT id, name FROM Person ORDER BY id')->fetch_all(MYSQLI_ASSOC);
        }
        $db = new PDO('pgsql:host=postgres;dbname=labdb', 'pguser', getenv('POSTGRES_PASSWORD'));
        return $db->query('SELECT id, name FROM person ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException | mysqli_sql_exception $e) {
        http_response_code(503);
        error_log($source . ' error: ' . $e->getCode());
        return [];
    }
}
$tables = ['MySQL' => people('MySQL'), 'PostgreSQL' => people('PostgreSQL')];
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MySQL и PostgreSQL</title>
  <style>
    body{font:14px/1.43 "Helvetica Neue",Arial,sans-serif;color:#333}
    .container{max-width:1140px;margin:auto;padding:0 15px}
    h1,h2{font-weight:500;line-height:1.1;margin:20px 0 10px}
    h1{font-size:36px}h2{font-size:30px}
    table{width:100%;border-collapse:collapse;margin-bottom:20px}
    th,td{padding:8px;text-align:left;border-bottom:1px solid #ddd}
    th{border-width:2px}th:first-child{width:20%}
    tbody tr:nth-child(odd){background:#f9f9f9}
  </style>
</head>
<body>
<main class="container">
  <h1>Hi! I'm happy</h1>
  <?php foreach ($tables as $source => $rows): ?>
    <?php if ($source === 'PostgreSQL'): ?><h2>Данные из PostgreSQL</h2><?php endif ?>
    <table aria-label="<?= $source ?>">
      <thead><tr><th>ID</th><th><?= $source === 'MySQL' ? 'Name' : 'Имя' ?></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $person): ?>
        <tr><td><?= (int)$person['id'] ?></td><td><?= htmlspecialchars($person['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td></tr>
      <?php endforeach ?>
      <?php if (!$rows): ?><tr><td colspan="2">Нет данных из <?= $source ?></td></tr><?php endif ?>
      </tbody>
    </table>
  <?php endforeach ?>
</main>
</body>
</html>
