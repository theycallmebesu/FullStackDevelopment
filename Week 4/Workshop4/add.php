<?php
require_once 'functions.php';
require __DIR__ . '/connect.php';

$levels      = $pdo->query('SELECT level_id, level_name FROM Levels ORDER BY level_id')->fetchAll();
$errors      = [];
$title       = '';
$description = '';
$duration    = '';
$levelId     = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title       = trim($_POST['title'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $duration    = filter_var($_POST['duration'] ?? '', FILTER_VALIDATE_INT);
  $levelId     = filter_var($_POST['level_id'] ?? '', FILTER_VALIDATE_INT);

  if ($title === '' || mb_strlen($title) > 200) {
    $errors[] = 'Title is required and must be 200 characters or fewer.';
  }
  if (mb_strlen($description) > 1000) {
    $errors[] = 'Description must be 1000 characters or fewer.';
  }
  if ($duration === false || $duration < 1 || $duration > 104) {
    $errors[] = 'Duration must be a whole number of weeks between 1 and 104.';
  }
  if ($levelId === false || !in_array($levelId, array_column($levels, 'level_id'))) {
    $errors[] = 'Please choose a valid level.';
  }

  // Only save the image if everything else is valid
  $imageFile = null;
  if (!$errors) {
    $imageFile = saveUploadedImage($_FILES['file'] ?? null, $errors);
  }

  if (!$errors) {
    try {
      $stmt = $pdo->prepare(
        'INSERT INTO Courses (title, description, image, duration, level_id)
         VALUES (:title, :description, :image, :duration, :level_id)'
      );
      $stmt->execute([
        'title'       => $title,
        'description' => $description,
        'image'       => $imageFile, // NULL when no file was chosen
        'duration'    => $duration,
        'level_id'    => $levelId,
      ]);
      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      deleteUploadedImage($imageFile);
      error_log($e->getMessage());
      $errors[] = 'The record could not be saved. Please try again.';
    }
  }
}

$pageTitle    = 'Add Course';
$buttonText   = 'Add';
$currentImage = null;
require __DIR__ . '/header.php';
?>

  <div class="layout single">
    <main>
      <section>
        <h2>Add Course</h2>
        <?php require __DIR__ . '/course-form.php'; ?>
      </section>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
