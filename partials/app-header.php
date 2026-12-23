<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0284c7">
    <title><?= e($pageTitle) ?> · LensaLaporan</title>
    <script>
        (function() {
            var theme = localStorage.getItem('lensa_theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    <link rel="stylesheet" href="assets/css/tokens.css">
    <link rel="stylesheet" href="assets/css/app.css">
    <style>
        body, h1, h2, h3, h4, button, input, select, textarea {
            font-family: "Segoe UI Light", "Segoe UI", -apple-system, BlinkMacSystemFont, sans-serif;
            font-weight: 300;
        }
        strong, b, th { font-weight: 600; }
    </style>
</head>
<body>
<a class="skip-link" href="#main-content">Lewati ke konten</a>
<div class="app-shell">
    <?php require __DIR__ . '/sidebar.php'; ?>
    <div class="app-column">
        <?php require __DIR__ . '/topbar.php'; ?>
        <main class="main-content" id="main-content" tabindex="-1">
