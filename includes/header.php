<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/../config/constants.php";

$title = $title ?? SITE_NAME;
$cssPath = $cssPath ?? (BASE_URL . "assets/css/style.css");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($title); ?></title>
<link rel="stylesheet" href="<?php echo htmlspecialchars($cssPath); ?>">
</head>

<body>

<div class="page">
<div class="main">