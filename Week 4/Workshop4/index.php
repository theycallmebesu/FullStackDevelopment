<?php
require_once 'functions.php';
require __DIR__ . '/connect.php';

$levels  = $pdo->query('SELECT level_id, level_name FROM Levels ORDER BY level_id')->fetchAll();
$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where  = [];
$params = [];

if ($search !== '') {
  $where[] = 'c.title LIKE :search';
  $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
  $where[] = 'c.level_id = :filter';
  $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Courses c JOIN Levels l ON c.level_id = l.level_id';

// Count (for pagination)
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

// This page of courses
$sql = 'SELECT c.course_id, c.title, c.description, c.image, c.duration, l.level_name'
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
  $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Total study time for everything that matches the search/filter
$sumStmt = $pdo->prepare('SELECT c.duration' . $fromSql . $whereSql);
$sumStmt->execute($params);
$totalWeeks = getTotalWeeks($sumStmt->fetchAll());

$pageTitle = 'Student Learning Resource Platform';
require __DIR__ . '/header.php';
?>

  <div class="layout">

    <!-- MAIN CONTENT -->
    <main>

      <!-- COURSES -->
      <section id="courses">
        <h2>Courses</h2>
        <p class="intro">Build your skills step by step. Search, filter by level, or add your own course.</p>

        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search courses"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach ($levels as $l): ?>
              <option value="<?= (int) $l['level_id'] ?>" <?= $filter === (string) $l['level_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($l['level_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php#courses">Reset</a>
        </form>

        <div class="card-group">
          <?php if (!$rows): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($rows as $row): ?>
            <article class="card">
              <?php if (!empty($row['image'])): ?>
                <img src="<?= htmlspecialchars(imageUrl($row['image'])) ?>"
                     alt="<?= htmlspecialchars($row['title']) ?>">
              <?php endif; ?>
              <h3><?= htmlspecialchars($row['title']) ?></h3>
              <p class="meta">
                <?= htmlspecialchars($row['level_name']) ?>
                <?php if ($row['duration'] !== null): ?>
                  &middot; <?= htmlspecialchars(formatDuration($row['duration'])) ?>
                <?php endif; ?>
              </p>
              <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
              <div class="card-actions">
                <a href="edit.php?id=<?= (int) $row['course_id'] ?>">Edit</a>
                <a href="delete.php?id=<?= (int) $row['course_id'] ?>" class="danger">Delete</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <p class="total">Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?></p>

        <?php if ($totalPages > 1): ?>
          <p class="pagination">
            <?php
            for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ['page' => $i];
              if ($search !== '') { $linkParams['q'] = $search; }
              if ($filter !== '') { $linkParams['filter'] = $filter; }
              $url   = 'index.php?' . http_build_query($linkParams) . '#courses';
              $class = $i === $page ? ' class="current"' : '';
              echo '<a href="' . htmlspecialchars($url) . '"' . $class . '>' . $i . '</a> ';
            }
            ?>
          </p>
        <?php endif; ?>
      </section>

      <!-- RESOURCES -->
      <section id="resources">
        <h2>Study Resources</h2>
        <div class="resource-grid">
          <article class="featured">
            <h3>Featured: Web Dev Roadmap</h3>
            <p>A full study path from beginner to job-ready developer.</p>
          </article>
          <article><h3>Cheat Sheets</h3><p>Quick references.</p></article>
          <article><h3>E-Books</h3><p>Free reading.</p></article>
          <article><h3>Past Papers</h3><p>Exam practice.</p></article>
          <article><h3>Tutorials</h3><p>Step by step.</p></article>
        </div>

        <h3 class="sub-title">Recommended Study Path</h3>
        <ol>
          <li>Learn HTML basics</li>
          <li>Style pages with CSS</li>
          <li>Practice with small projects</li>
        </ol>

        <h3 class="sub-title">Useful Links</h3>
        <ul>
          <li><a href="https://developer.mozilla.org" target="_blank">MDN Web Docs</a></li>
          <li><a href="https://www.w3schools.com" target="_blank">W3Schools</a></li>
        </ul>
      </section>

      <!-- MEDIA LAB -->
      <section id="media">
        <h2>Media Lab</h2>

        <figure>
          <img src="images/7.jpg" alt="Students learning together">
          <figcaption>Figure 1: Studying with others helps you learn faster.</figcaption>
        </figure>

        <h3 class="sub-title">Watch: Course Introduction</h3>
        <video controls preload="metadata" poster="images/7.jpg">
          <source src="media/v1.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>

        <h3 class="sub-title">Listen: Study Music</h3>
        <audio controls>
          <source src="media/a1.mp3" type="audio/mpeg">
          Your browser does not support the audio tag.
        </audio>
      </section>

    </main>

    <!-- SIDEBAR -->
    <aside id="announcements">
      <h2>Announcements</h2>
      <ul>
        <li>Week 4 workshop is live</li>
        <li>New HTML notes uploaded</li>
        <li>Library open late on Fridays</li>
      </ul>
    </aside>

  </div>

<?php require __DIR__ . '/footer.php'; ?>
