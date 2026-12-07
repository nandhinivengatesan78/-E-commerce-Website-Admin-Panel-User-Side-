<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_method('GET');
send(db()->query('SELECT id, name FROM categories ORDER BY name')->fetchAll());
