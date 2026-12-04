<?php
require_once __DIR__ . '/includes/auth.php';

unset($_SESSION['admin']);
session_destroy();
redirect('login.php');
