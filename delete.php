<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/upload.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT module_title, image FROM modules WHERE module_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM modules WHERE module_id = :id');
        $del->execute(['id' => $id]);
        removeImage($record['image']);
        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This module could not be deleted. It may still have resources.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete module</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-page">
    <h1>Delete module</h1>
    <?php if ($error): ?>
      <p class="errors"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <p>Are you sure you want to delete
       <strong><?= htmlspecialchars($record['module_title']) ?></strong>?</p>
    <form method="post">
      <button type="submit">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </div>
</body>
</html>
