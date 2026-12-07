<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_method('POST');
$user = require_user();
db()->prepare('UPDATE users SET token = NULL WHERE id = ?')->execute([$user['id']]);
send(['ok' => true]);
