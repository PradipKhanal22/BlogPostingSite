<?php
function uuid4() {
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
}
$pdo = new PDO('sqlite:' . __DIR__ . '/../database/database.sqlite');
$followerId = $argv[1] ?? 1;
$notifiableId = $argv[2] ?? 2;
$data = json_encode(['type'=>'follower','follower_id'=> (int)$followerId, 'follower_name' => 'Test Follower']);
$id = uuid4();
$now = (new DateTime())->format('Y-m-d H:i:s');
$stmt = $pdo->prepare('INSERT INTO notifications (id, type, notifiable_type, notifiable_id, data, read_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NULL, ?, ?)');
$stmt->execute([$id, 'App\\Notifications\\NewFollower', 'App\\Models\\User', $notifiableId, $data, $now, $now]);
echo "Inserted notification $id for user $notifiableId\n";
