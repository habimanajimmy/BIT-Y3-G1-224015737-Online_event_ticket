<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EventFlow — Online Tickets</title>
    <link rel="stylesheet" href="<?= esc(assetUrl('css/style.css')) ?>">
    <link rel="stylesheet" href="<?= esc(assetUrl('css/events.css')) ?>">
    <link rel="stylesheet" href="<?= esc(assetUrl('css/dashboard.css')) ?>">
    <link rel="stylesheet" href="<?= esc(assetUrl('css/auth.css')) ?>">
</head>
<body>
<?php require __DIR__ . '/navigation.php'; ?>
<main class="page-shell">
<?php if ($message = flash('success')): ?>
    <div class="alert alert-success"><?= esc($message) ?></div>
<?php endif; ?>
