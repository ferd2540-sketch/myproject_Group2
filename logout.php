<?php
require_once __DIR__ . '/functions.php';

$_SESSION = [];
session_destroy();
setcookie('remember_user', '', time() - 3600, '/');
redirect('login.php');
