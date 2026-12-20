<?php
require_once 'functions.php';
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
  header('Location: index.php');
  exit;
}

$stmt = $pdo->prepare('SELECT course_id, title, image FROM Courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
  exit('Record not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $del = $pdo->prepare('DELETE FROM Courses WHERE course_id = :id');
    $del->execute(['id' => $id]);

    deleteUploadedImage($record['image']);

    header('Location: index.php');
    exit;
  } catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'This record could not be deleted.';
  }
}

$pageTitle = 'Delete Course';
require __DIR__ . '/header.php';
?>

  <div class="layout single">
    <main>
      <section>
        <h2>Delete Course</h2>

        <?php if ($error): ?>
          <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p>Are you sure you want to delete
          <strong><?= htmlspecialchars($record['title']) ?></strong>?</p>

        <form method="post" class="form-actions">
          <button type="submit" class="danger-btn">Yes, delete</button>
          <a href="index.php">Cancel</a>
        </form>
      </section>
    </main>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
