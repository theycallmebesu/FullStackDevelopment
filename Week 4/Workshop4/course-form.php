<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= htmlspecialchars($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="course-form">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" maxlength="200"
         value="<?= htmlspecialchars($title) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="4" maxlength="1000"><?= htmlspecialchars($description) ?></textarea>

  <label for="duration">Duration (weeks)</label>
  <input type="number" id="duration" name="duration" min="1" max="104"
         value="<?= htmlspecialchars((string) $duration) ?>">

  <label for="level_id">Level</label>
  <select id="level_id" name="level_id">
    <option value="">Choose a level</option>
    <?php foreach ($levels as $l): ?>
      <option value="<?= (int) $l['level_id'] ?>" <?= (int) $levelId === (int) $l['level_id'] ? 'selected' : '' ?>>
        <?= htmlspecialchars($l['level_name']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <?php if (!empty($currentImage)): ?>
    <p class="current-image">Current image:</p>
    <img src="<?= htmlspecialchars(imageUrl($currentImage)) ?>" alt="Current course image" class="preview">
  <?php endif; ?>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file"
         accept="image/jpeg,image/png,image/webp">

  <div class="form-actions">
    <button type="submit"><?= htmlspecialchars($buttonText) ?></button>
    <a href="index.php">Cancel</a>
  </div>
</form>
