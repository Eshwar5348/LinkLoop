
<?php
require_once __DIR__ . '/auth.php';
$pageTitle = $pageTitle ?? "LinkLoop";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | LinkLoop</title>

    <link rel="stylesheet"
          href="/linkloop/assets/css/style.css?v=10">
</head>

<body>

<div class="ambient-glow"></div>
