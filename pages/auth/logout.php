<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
iga_logout();
header('Location: ' . iga_url('pages/auth/login.php'));
exit;
