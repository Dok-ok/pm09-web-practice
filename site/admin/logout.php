<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
session_start_once();
$_SESSION = [];
session_destroy();
redirect('login.php');
