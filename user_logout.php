<?php
require_once __DIR__ . '/config.php';
unset($_SESSION['user_id'], $_SESSION['user_name']);
header('Location: index.php');
exit;
