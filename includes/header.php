<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$basePath = $basePath ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital MS</title>
    <link rel="stylesheet" href="<?= $basePath ?>assets/style.css">
</head>
<body>