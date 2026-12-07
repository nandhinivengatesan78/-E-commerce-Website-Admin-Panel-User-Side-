<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_method('GET');
require_admin();
send(db()->query("SELECT id, name, email, created_at FROM users WHERE role = 'user' ORDER BY id DESC")->fetchAll());
