<?php
require_once 'classes/Database.php';

$test = new Database();
$conn = $test->connect();

echo "Συνδέθηκε!";