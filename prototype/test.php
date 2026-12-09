<?php

session_start();

require_once 'classes/Database.php';

echo $_SESSION['user_id'];
echo $_SESSION['role_id'];