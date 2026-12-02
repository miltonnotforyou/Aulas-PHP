<?php
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$adminPathPosition = strpos($scriptPath, '/admin/');
$appBasePath = $adminPathPosition === false
    ? ''
    : rtrim(substr($scriptPath, 0, $adminPathPosition), '/');
