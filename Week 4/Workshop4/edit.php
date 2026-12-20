<?php
require_once 'functions.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
  header('Location: index.php');
  exit;
}

$stmt = $pdo->prepare(
  'SELECT course_id, title, description, duration, level_id, image FROM Courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
  exit('Record not found.');
}

$levels      = $pdo->query('SELECT level_id, level_name FROM Levels ORDER BY level_id')->fetchAll();
$title       = $record['title'];
$description = $record['description'] ?? '';
$duration    = $record['duration'] ?? '';
$levelId     = $record['level_id'];
$errors      = [];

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

  $imageFile = null;
  if (!$errors) {
    $imageFile = saveUploadedImage($_FILES['file'] ?? null, $errors);
  }

  if (!$errors) {
    try {
      // COALESCE keeps the current image when no new file was uploaded
      $stmt = $pdo->prepare(
        'UPDATE Courses
         SET title = :title,
             description = :description,
             duration = :duration,
             level_id = :level_id,
             image = COALESCE(:image, image)
         WHERE course_id = :id'
      );
      $stmt->execute([
        'title'       => $title,
        'description' => $description,
        'duration'    => $duration,
        'level_id'    => $levelId,
        'image'       => $imageFile, // NULL keeps the current image
        'id'          => $id,
      ]);

      // Remove the old uploaded image after the new one is saved
      if ($imageFile !== null) {
        deleteUploadedImage($record['image']);
      }

      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      deleteUploadedImage($imageFile);
      error_log($e->getMessage());
      $errors[] = 'The record could not be saved. Please try again.';
    }
  }
}

$pageTitle    = 'Edit Course';
$buttonText   = 'Save changes';
$currentImage = $record['image'];
require __DIR__ . '/header.php';
?>

  <div class="layout single">
    <main>
      <section>
        <h2>Edit Course</h2>
        <?php require __DIR__ . '/course-form.php'; ?>
      </section>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
