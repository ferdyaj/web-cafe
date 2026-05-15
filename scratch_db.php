<?php
$mysqli = new mysqli('127.0.0.1', 'root', '', 'cafe');
if ($mysqli->connect_error) die('Connect Error');
$mysqli->query('ALTER TABLE orders MODIFY table_id INT(11) UNSIGNED NULL');
$mysqli->query('ALTER TABLE orders ADD COLUMN payment_method VARCHAR(50) DEFAULT \'tunai\' AFTER total_amount');
echo 'Database updated';
