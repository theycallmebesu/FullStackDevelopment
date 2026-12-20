<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Study With Me') ?> | Study With Me</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- HEADER -->
  <header>
    <h1>Study with Me</h1>
    <p>Your home for learning resources</p>
  </header>

  <!-- NAVIGATION -->
  <nav>
    <ul>
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="add.php">Add Course</a></li>
      <li><a href="index.php#resources">Resources</a></li>
      <li><a href="index.php#media">Media Lab</a></li>
      <li><a href="index.php#announcements">Announcements</a></li>
    </ul>
  </nav>
