<?php
const LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

function h($value) {
  return htmlspecialchars((string) $value);
}

function formatDuration($weeks) {
  $weeks = (int) $weeks;
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
  return array_filter($courses, fn($c) => $c['CourseLevel'] === $level);
}

function getCourseSummaries($courses) {
  return array_map(
    fn($c) => $c['CourseTitle'] . ' (' . formatDuration($c['CourseWeeks']) . ')',
    $courses
  );
}

function getTotalWeeks($courses) {
  return array_reduce($courses, fn($total, $c) => $total + (int) $c['CourseWeeks'], 0);
}

function courseCard($row) {
  $img = !empty($row['CourseImage'])
    ? 'uploads/' . rawurlencode($row['CourseImage'])
    : 'Assets/subject.png';
  $id = (int) $row['CourseID'];
  ?>
  <article class="subject-card">
    <figure>
      <img src="<?= h($img) ?>" alt="">
      <figcaption><?= h($row['CourseTitle']) ?></figcaption>
    </figure>
    <p><?= h($row['CourseDescription']) ?></p>
    <span><?= h($row['CourseLevel']) ?> · <?= formatDuration($row['CourseWeeks']) ?></span>
    <p class="actions">
      <a href="edit.php?id=<?= $id ?>">Edit</a>
      <a href="delete.php?id=<?= $id ?>">Delete</a>
    </p>
  </article>
  <?php
}
