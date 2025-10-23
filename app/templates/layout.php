<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($page_title ?? 'My Site') ?></title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/style.css">
    </head>
<body>
    <div class="container">
        <?= $content; ?>
    </div>
</body>
</html>