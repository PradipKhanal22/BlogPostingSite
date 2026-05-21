<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/../database/database.sqlite');
$stmt = $pdo->query('SELECT id, notifiable_type, notifiable_id, type, read_at, created_at FROM notifications ORDER BY created_at DESC LIMIT 15');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($rows, JSON_PRETTY_PRINT);
