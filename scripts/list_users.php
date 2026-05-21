<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/../database/database.sqlite');
$stmt = $pdo->query('SELECT id, name, email FROM users ORDER BY id LIMIT 20');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    echo $r['id'] . "\t" . $r['name'] . "\t" . $r['email'] . "\n";
}
