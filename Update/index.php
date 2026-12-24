<?php
$files = scandir(__DIR__);
?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <title>Update Dizini</title>
</head>
<body>
  <h1>Update Dizini</h1>
  <ul>
    <?php foreach ($files as $file): ?>
      <?php if ($file === '.' || $file === '..' || $file === 'index.php' || $file === '.htaccess') continue; ?>
      <li><a href="<?= htmlspecialchars($file, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($file, ENT_QUOTES, 'UTF-8') ?></a></li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
