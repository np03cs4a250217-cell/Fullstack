<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($heading) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-page">
    <h1><?= htmlspecialchars($heading) ?></h1>

    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <label for="module_title">Title</label>
      <input type="text" id="module_title" name="module_title"
             value="<?= htmlspecialchars($data['module_title']) ?>">

      <label for="description">Description</label>
      <textarea id="description" name="description" rows="4"><?= htmlspecialchars($data['description'] ?? '') ?></textarea>

      <label for="level">Level</label>
      <select id="level" name="level">
        <?php foreach (LEVELS as $level): ?>
          <option <?= $data['level'] === $level ? 'selected' : '' ?>><?= $level ?></option>
        <?php endforeach; ?>
      </select>

      <label for="duration_weeks">Duration (weeks)</label>
      <input type="number" id="duration_weeks" name="duration_weeks"
             value="<?= htmlspecialchars((string) $data['duration_weeks']) ?>">

      <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
      <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

      <button type="submit"><?= htmlspecialchars($button) ?></button>
      <a href="index.php">Cancel</a>
    </form>
  </div>
</body>
</html>
