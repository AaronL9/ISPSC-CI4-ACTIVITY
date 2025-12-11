<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - Inventory</title>
</head>
<body>

  <?= $this->renderSection('content') ?>

  <?php if (getenv("CI_ENVIRONMENT") === 'development'): ?>
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/main.js"></script>
  <?php else: ?>
    <script type="module" src="<?= vite_asset('src/main.ts'); ?>"></script>
  <?php endif; ?>
</body>
</html>