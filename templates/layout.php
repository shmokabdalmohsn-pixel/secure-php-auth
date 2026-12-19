<?php use App\View; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= View::e($title) ?> · Secure PHP Auth</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="card">
    <h1><?= View::e($title) ?></h1>
    <?= $content /* already escaped inside each template */ ?>
</main>
</body>
</html>
