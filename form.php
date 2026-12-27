<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
  </ul>
<?php endif; ?>
<form method="post" enctype="multipart/form-data">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="150" value="<?= e($course['title']) ?>">
  <label for="description">Description</label>
  <textarea id="description" name="description" rows="4" maxlength="500"><?= e($course['description']) ?></textarea>
  <label for="level">Level</label>
  <select id="level" name="level">
    <?php foreach (LEVELS as $level): ?>
      <option <?= $course['level'] === $level ? 'selected' : '' ?>><?= $level ?></option>
    <?php endforeach; ?>
  </select>
  <label for="weeks">Length in weeks</label>
  <input type="number" id="weeks" name="weeks" min="1" max="52" value="<?= e($course['weeks']) ?>">
  <label for="tag">Tag (optional)</label>
  <input type="text" id="tag" name="tag" maxlength="50" value="<?= e($course['tag']) ?>">
  <label for="link">Docs link (optional)</label>
  <input type="url" id="link" name="link" maxlength="255" value="<?= e($course['link']) ?>">
  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">
  <button type="submit"><?= $button ?></button>
  <a href="index.php">Cancel</a>
</form>
