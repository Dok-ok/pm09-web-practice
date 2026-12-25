<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$user = require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}
csrf_check();

$id = (int)($_POST['id'] ?? 0);
$objectId = (int)($_POST['object_id'] ?? 0);

// Удаляем измерение только если объект принадлежит пользователю
$check = db()->prepare('SELECT m.id FROM measurements m
                        JOIN objects o ON o.id = m.object_id
                        WHERE m.id = ? AND o.user_id = ?');
$check->execute([$id, $user['id']]);
if ($check->fetch()) {
    db()->prepare('DELETE FROM measurements WHERE id = ?')->execute([$id]);
    flash('Измерение удалено.');
}

redirect('object.php?id=' . $objectId);
