<?php
declare(strict_types=1);
function escape(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$sources = [
    'MySQL' => ['mysql:host=db;dbname=myDb;charset=utf8mb4', 'MYSQL_PASSWORD', 'SELECT id, name FROM Person ORDER BY id'],
    'PostgreSQL' => ['pgsql:host=postgres;dbname=lab', 'POSTGRES_PASSWORD', 'SELECT id, name FROM person ORDER BY id']
];
$results = [];
foreach ($sources as $label => [$dsn, $key, $query]) {
    try {
        $conn = new PDO($dsn, 'student', getenv($key), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $results[$label] = $conn->query($query)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        http_response_code(503);
        error_log($label . ' SQLSTATE ' . $e->getCode());
        $results[$label] = null;
    }
}
?>
<!doctype html>
<html lang="ru"><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Docker Compose · Две базы данных</title>
<style>
body{background:#f2f6fa;color:#192f45;font:17px/1.5 system-ui;margin:9vh auto;padding:0 5%;max-width:950px}
main{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));gap:24px}
section{background:white;border:1px solid #d5e0eb;border-radius:16px;padding:24px}
h2{margin:0;color:#006c67}section+section h2{color:#235eaa}
table{width:100%;border-collapse:collapse;margin:15px 0}td,th{text-align:left;padding:10px;border-bottom:1px solid #d5e0eb}
small{color:#526a80}
</style>
<body><small>Docker Compose / PHP · PDO</small><h1>Данные из двух баз</h1>
<main>
<?php foreach ($results as $label => $rows): ?>
<section><h2><?= escape($label) ?></h2>
<?php if ($rows === null): ?>
<p>Не удалось прочитать данные.</p>
<?php else: ?>
<table><thead><tr><th>id</th><th>name</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?>
<tr><td><?= (int)$row['id'] ?></td><td><?= escape($row['name']) ?></td></tr>
<?php endforeach; ?>
</tbody></table><small>Записей в таблице: <?= count($rows) ?></small>
<?php endif; ?></section>
<?php endforeach; ?>
</main></body></html>
