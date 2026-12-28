<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';


$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$where = [];
$params = [];
if ($search !== '') {
  $where[] = 'm.CourseTitle LIKE :search';
  $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
  $where[] = 'm.CourseLevel = :filter';
  $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM courses m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalPages = max(1, (int) ceil((int) $count->fetchColumn() / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare('SELECT m.*' . $fromSql . $whereSql
  . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset');
foreach ($params as $key => $value) {
  $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// All courses, for the Beginner and At a glance sections
$all = $pdo->prepare('SELECT * FROM courses ORDER BY CourseID');
$all->execute();
$allCourses = $all->fetchAll();
$beginnerCourses = getCoursesByLevel($allCourses, 'Beginner');

require __DIR__ . '/header.php';
?>
    <div class="page">
      <main>
        <section id="home">
          <h1>Welcome Aashutosh Chaudhary, what would you like to do today?</h1>
          <div class="home-cards">
<?php foreach ([
  ['#subjects', 'Learn / Revise', 'Learn something new, or revise what you have already studied.'],
  ['#media', 'Watch / Listen', 'Watch lecture videos and listen to audio lessons.'],
  ['#resources', 'Study Resources', 'Download notes, past papers and practice worksheets.'],
  ['#announcements', 'Announcements', 'Check upcoming deadlines and important updates.'],
] as [$link, $label, $text]): ?>
            <a class="home-card" href="<?= $link ?>">
              <p class="home-card-title"><img src="Assets/heroIcon.svg" alt="" /><?= $label ?></p>
              <p><?= $text ?></p>
            </a>
<?php endforeach; ?>
          </div>
        </section>

        <section id="subjects">
          <h2>Subjects</h2>
          <form class="search-form" method="get" action="index.php#subjects">
            <input type="search" name="q" placeholder="Search by title" value="<?= h($search) ?>">
            <select name="filter">
              <option value="">All levels</option>
              <?php foreach (LEVELS as $level): ?>
                <option <?= $filter === $level ? 'selected' : '' ?>><?= $level ?></option>
              <?php endforeach; ?>
            </select>
            <button type="submit">Search</button>
            <a href="index.php#subjects">Reset</a>
          </form>
          <?php if (!$rows): ?><p>No records found.</p><?php endif; ?>
          <div class="subjects-grid">
            <?php foreach ($rows as $row) courseCard($row); ?>
          </div>
          <nav class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++):
              $link = ['page' => $i];
              if ($search !== '') $link['q'] = $search;
              if ($filter !== '') $link['filter'] = $filter;
            ?>
              <a href="<?= h('index.php?' . http_build_query($link) . '#subjects') ?>" <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
            <?php endfor; ?>
          </nav>
        </section>

        <section id="beginner">
          <h2>Beginner Courses</h2>
          <?php if (!$beginnerCourses): ?><p>No records found.</p><?php endif; ?>
          <div class="subjects-grid">
            <?php foreach ($beginnerCourses as $row) courseCard($row); ?>
          </div>
        </section>

        <section id="glance">
          <h2>Course at a glance</h2>
          <ul>
            <?php foreach (getCourseSummaries($allCourses) as $summary): ?>
              <li><?= h($summary) ?></li>
            <?php endforeach; ?>
          </ul>
          <p>Total study time: <?= formatDuration(getTotalWeeks($allCourses)) ?></p>
        </section>

        <section id="media">
          <h2>Video and Audio Lessons</h2>
          <div class="media-grid">
            <article class="media-video">
              <h3>Featured Lesson: What is a Class?</h3>
              <video controls poster="https://www.mysecondteacher.com.np/_next/static/media/Sulav-Sir-and-Alisha-1-cropped.0a7j8rq3z2mne.webp">
                <source src="" type="video/mp4" />
              </video>
            </article>
            <article class="media-audio">
              <h3>Audio Lesson: Revision Podcast</h3>
              <p>Listen to a 10 minute summary of this week's topics.</p>
              <audio controls><source src="" type="audio/mpeg" /></audio>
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
    <footer><p>&copy; 2026 MyThirdTeacher</p></footer>
  </body>
</html>
