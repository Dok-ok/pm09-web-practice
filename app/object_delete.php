<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
$user = require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}
csrf_check();

$id = (int)($_POST['id'] ?? 0);
$del = db()->prepare('DELETE FROM objects WHERE id = ? AND user_id = ?');
$del->execute([$id, $user['id']]);

flash('Объект удалён вместе со всеми измерениями.');
redirect('dashboard.php');
