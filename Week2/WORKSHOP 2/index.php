<?php
require_once 'functions.php';

$featuredCourses = [
  [
    "title" => "HTML &amp; CSS Basics",
    "description" => "Learn to build and style web pages from scratch.",
    "image" => "images/4.png",
    "alt" => "Students learning together",
    "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
  ],
  [
    "title" => "JavaScript Intro",
    "description" => "Make your pages interactive with core JS concepts.",
    "image" => "images/5.png",
    "alt" => "Student studying with a laptop",
    "category" => ["Level" => "Intermediate", "Length" => "8 weeks"]
  ],
  [
    "title" => "Databases",
    "description" => "Understand tables, queries, and relationships.",
    "image" => "images/6.png",
    "alt" => "Group of students discussing a lesson",
    "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
  ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Study With Me | Student Learning Resource Platform</title>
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
      <li><a href="#courses">Courses</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#media">Media Lab</a></li>
      <li><a href="#announcements">Announcements</a></li>
    </ul>
  </nav>

  <div class="layout">

    <!-- MAIN CONTENT -->
    <main>

      <!-- COURSES -->
      <section id="courses">
        <h2>Featured Courses</h2>
        <p class="intro">Start with these beginner-friendly courses and build your skills step by step.</p>
        <div class="card-group">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <a href="#">View course</a>
            </article>
          <?php endforeach; ?>
        </div>

        <!-- BEGINNER COURSES (array_filter) -->
        <h3 class="sub-title">Beginner Courses</h3>
        <div class="card-group">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <a href="#">View course</a>
            </article>
          <?php endforeach; ?>
        </div>

        <!-- COURSE AT A GLANCE (array_map) -->
        <h3 class="sub-title">Course at a glance</h3>
        <ul>
          <?php foreach ($courseSummaries as $line): ?>
            <li><?= $line ?></li>
          <?php endforeach; ?>
        </ul>

        <!-- TOTAL STUDY TIME (array_reduce) -->
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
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
        <video controls preload="metadata" poster="images/2.jpg">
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
        <li>Week 1 workshop is live</li>
        <li>New HTML notes uploaded</li>
        <li>Library open late on Fridays</li>
      </ul>
    </aside>

  </div>

  <!-- FOOTER -->
  <footer>
    <div class="footer-grid">
      <div>
        <h3>StudyNest</h3>
        <p>Free learning resources for students.</p>
      </div>
      <div>
        <h3>Quick Links</h3>
        <ul>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#media">Media Lab</a></li>
        </ul>
      </div>
      <div>
        <h3>Contact</h3>
        <p>info@studynest.example</p>
      </div>
    </div>
    <p class="copyright">&copy; 2026 StudyNest. Built for Herald College Week 2 Workshop.</p>
  </footer>

</body>
</html>