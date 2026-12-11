<?php

  function formatDuration($weeks) {
    $weeks = (int) $weeks;
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
  }


  function getCoursesByLevel($courses, $level) {
    return array_filter(
      $courses,
      fn($course) => $course["category"]["Level"] === $level
    );
  }

  function getCourseSummaries($courses) {
    return array_map(
      fn($course) => $course["title"] . " (" . $course["category"]["Length"] . ")",
      $courses
    );
  }

  function getTotalWeeks($courses) {
    return array_reduce(
      $courses,
      fn($total, $course) => $total + (int) $course["category"]["Length"],
      0
    );
  }

  $featuredCourses = [
    [
      "title" => "4CS019 Introduction to Object-Oriented Programming",
      "description" => "Learn classes, objects, inheritance and polymorphism using Java.",
      "imgSrc" => "Assets/subject.png",
      "alt" => "Java code on a laptop screen",
      "category" => ["Level" => "Beginner", "Length" => "8 weeks"]
    ],
    [
      "title" => "4CS020 Introduction to Databases",
      "description" => "Design tables, write SQL queries and understand data relationships.",
      "imgSrc" => "Assets/subject.png",
      "alt" => "Database tables and SQL queries",
      "category" => ["Level" => "Intermediate", "Length" => "6 weeks"]
    ],
    [
      "title" => "4CS021 Web Development Basics",
      "description" => "Build web pages with HTML, CSS and PHP from scratch.",
      "imgSrc" => "Assets/subject.png",
      "alt" => "HTML code in a code editor",
      "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
      "title" => "4CS022 Data Structures and Algorithms",
      "description" => "Understand lists, trees, sorting and searching techniques.",
      "imgSrc" => "Assets/subject.png",
      "alt" => "A tree diagram of connected nodes",
      "category" => ["Level" => "Advanced", "Length" => "10 weeks"]
    ],
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MyThirdTeacher - Student Learning Resource Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <header>
      <nav class="header-nav">
        <a href="#home">
          <img
            class="header-logo"
            src="Assets/Logo.png"
            alt="MyThirdTeacher logo"
          />
        </a>
        <ul class="nav-links">
          <li><a href="#home">Home</a></li>
          <li><a href="#subjects">Subjects</a></li>
          <li><a href="#media">Media</a></li>
          <li><a href="#resources">Resources</a></li>
        </ul>
      </nav>
    </header>
    <div class="page">
      <main>
        <section id="home">
          <h1>Welcome Aashutosh Chaudhary, what would you like to do today?</h1>
          <div class="home-cards">
            <a class="home-card" href="#subjects">
              <p class="home-card-title">
                <img src="Assets/heroIcon.svg" alt="" />Learn / Revise
              </p>
              <p>
                Learn something new, or revise what you have already studied.
              </p>
            </a>
            <a class="home-card" href="#media">
              <p class="home-card-title">
                <img src="Assets/heroIcon.svg" alt="" />Watch / Listen
              </p>
              <p>Watch lecture videos and listen to audio lessons.</p>
            </a>
            <a class="home-card" href="#resources">
              <p class="home-card-title">
                <img src="Assets/heroIcon.svg" alt="" />Study Resources
              </p>
              <p>Download notes, past papers and practice worksheets.</p>
            </a>
            <a class="home-card" href="#announcements">
              <p class="home-card-title">
                <img src="Assets/heroIcon.svg" alt="" />Announcements
              </p>
              <p>Check upcoming deadlines and important updates.</p>
            </a>
          </div>
        </section>

        <section id="subjects">
          <h2>Subjects</h2>
          <div class="subjects-grid">
            <?php foreach ($featuredCourses as $course): ?>
              <article class="subject-card">
                <figure>
                  <img src="<?= $course["imgSrc"] ?>" alt="<?= $course["alt"] ?>" />
                  <figcaption><?= $course["title"] ?></figcaption>
                </figure>
                <p><?= $course["description"] ?></p>
                <span>
                  <?= $course["category"]["Level"] ?> ·
                  <?= formatDuration($course["category"]["Length"]) ?>
                </span>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section id="beginner">
          <h2>Beginner Courses</h2>
          <div class="subjects-grid">
            <?php foreach ($beginnerCourses as $course): ?>
              <article class="subject-card">
                <figure>
                  <img src="<?= $course["imgSrc"] ?>" alt="<?= $course["alt"] ?>" />
                  <figcaption><?= $course["title"] ?></figcaption>
                </figure>
                <p><?= $course["description"] ?></p>
                <span>
                  <?= $course["category"]["Level"] ?> ·
                  <?= formatDuration($course["category"]["Length"]) ?>
                </span>
              </article>
            <?php endforeach; ?>
          </div>
        </section>

        <section id="glance">
          <h2>Course at a glance</h2>
          <ul>
            <?php foreach ($courseSummaries as $summary): ?>
              <li><?= $summary ?></li>
            <?php endforeach; ?>
          </ul>
          <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
        </section>

        <section id="media">
          <h2>Video and Audio Lessons</h2>
          <div class="media-grid">
            <article class="media-video">
              <h3>Featured Lesson: What is a Class?</h3>
              <video
                controls
                poster="https://www.mysecondteacher.com.np/_next/static/media/Sulav-Sir-and-Alisha-1-cropped.0a7j8rq3z2mne.webp"
              >
                <source src="" type="video/mp4" />
              </video>
            </article>
            <article class="media-audio">
              <h3>Audio Lesson: Revision Podcast</h3>
              <p>Listen to a 10 minute summary of this week's topics.</p>
              <audio controls>
                <source src="" type="audio/mpeg" />
              </audio>
            </article>
          </div>
        </section>
        <section id="resources">
          <h2>Study Resources</h2>
          <div class="resources-grid">
            <article class="resource-card">
              <h3>Lecture Notes</h3>
              <ul>
                <li><a href="#resources">Week 1: Introduction</a></li>
                <li><a href="#resources">Week 2: Classes and Objects</a></li>
                <li><a href="#resources">Week 3: Inheritance</a></li>
              </ul>
            </article>
            <article class="resource-card">
              <h3>Study Tips</h3>
              <ol>
                <li>Review notes within 24 hours.</li>
                <li>Practice with past papers.</li>
                <li>Take a short break every hour.</li>
              </ol>
            </article>
          </div>
        </section>
      </main>
      <aside id="announcements" class="sidebar">
        <h2>Announcements</h2>
        <ul>
          <li><strong>12 Dec:</strong> Programming assignment due.</li>
          <li><strong>15 Dec:</strong> Database quiz opens.</li>
          <li><strong>20 Dec:</strong> Semester break begins.</li>
        </ul>
        <h2>Quick Links</h2>
        <ul>
          <li><a href="#subjects">All subjects</a></li>
          <li><a href="#resources">Past papers</a></li>
        </ul>
      </aside>
    </div>
    <footer>
      <p>&copy; 2026 MyThirdTeacher</p>
    </footer>
  </body>
</html>
