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
  <?php
    $subjects = [
      [
        "title" => "4CS019 Introduction to Object-Oriented Programming",
        "description" => "Learn classes, objects, inheritance and polymorphism using Java.",
        "imgSrc" => "Assets/subject.png"
      ],
      [
        "title" => "4CS020 Introduction to Databases",
        "description" => "Design tables, write SQL queries and understand data
                relationships.",
        "imgSrc" => "Assets/subject.png"
      ],
      [
        "title" => "4CS021 Web Development Basics",
        "description" => "Learn classes, objects, inheritance and polymorphism using Java.",
        "imgSrc" => "Assets/subject.png"
      ],

    ]
  ?>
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
          <?php foreach($subjects as $subject): ?>
            <article class="subject-card">
              <figure>
                <img src="<?= $subject["imgSrc"]?>" alt="Code on a laptop screen" />
                <figcaption>
                  <?= $subject["title"]?>
                </figcaption>
              </figure>
              <p>
                <?= $subject["description"]?>
              </p>
            </article>
          <?php endforeach; ?>
          </div>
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
