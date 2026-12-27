<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';
require __DIR__ . '/validate.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'm.module_title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.level = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM modules m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.module_id, m.module_title, m.description, m.level, m.duration_weeks, m.image'
     . $fromSql . $whereSql
     . ' ORDER BY m.module_id DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// The sections below the list always use every module, not just this page
$all = $pdo->query(
    'SELECT module_title, description, level, duration_weeks, image FROM modules ORDER BY module_id DESC'
)->fetchAll();
$beginnerRows = getCoursesByLevel($all, 'Beginner');
$summaries    = getCourseSummaries($all);
$totalWeeks   = getTotalWeeks($all);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ankit jarga magar week-2 workshop (student learning resources platform)</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="web-header">
    <nav>
      <a href="#home" class="logo">Ankit <span>Jarga Magar</span></a>
      <ul class="nav-links">
        <li><a href="#home">Home</a></li>
        <li><a href="#modules">Modules</a></li>
        <li><a href="add.php">Add module</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#about">About</a></li>
      </ul>
    </nav>
  </header>
  <main>

    <div class="content">
      <section class="p1" id="home">
        <img src="https://imgs.search.brave.com/XFvD4EO7mkcIMBty7jzPMpQYYZoWmSQFXOyNbssnhb0/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tZWRp/YS5pc3RvY2twaG90/by5jb20vaWQvMjE1/NzkwMjM2My9waG90/by9hc2lhbi13b21h/bi1zdHVkZW50LXdy/aXRpbmctbm90ZXMt/d2l0aC10ZXh0Ym9v/a3MtZm9yLWtub3ds/ZWRnZS1pbmZvcm1h/dGlvbi1hbmQtbGl0/ZXJhdHVyZS5qcGc_/cz02MTJ4NjEyJnc9/MCZrPTIwJmM9Nldk/THE4d2JRSEVIczIz/TWJQNzItQk5zU1hj/T1FfZVpuRHMxVmF1/bDZYbz0" alt="random image">
        <div class="p1-texts">
          <h1>Courses &amp; Contents</h1>
          <p>Learn at your own pace, Browse through the modules, watch lessons and revise on the go</p>
          <a href="#modules" class="button">Learn More</a>
        </div>
      </section>

      <section class="modules-section" id="modules">
        <h2>Modules</h2>
        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search by title"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach (LEVELS as $level): ?>
              <option <?= $filter === $level ? 'selected' : '' ?>><?= $level ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>
        <?php if (!$rows): ?>
          <p>No records found.</p>
        <?php endif; ?>
        <div class="gallery">
          <?php foreach ($rows as $index => $row): ?>
            <article class="card<?= $index === 0 ? ' feature' : '' ?>">
              <?php if (!empty($row['image'])): ?>
                <img src="uploads/<?= rawurlencode($row['image']) ?>" alt="">
              <?php endif; ?>
              <div class="card-body">
                <h3><?= htmlspecialchars($row['module_title']) ?></h3>
                <p><?= htmlspecialchars($row['description'] ?? '') ?></p>
                <p class="meta">
                  <?= htmlspecialchars($row['level'] ?? '') ?> &middot;
                  <?= formatDuration((int) $row['duration_weeks']) ?>
                </p>
                <a href="#resources" class="card-link">Open module</a>
                <p class="actions">
                  <a href="edit.php?id=<?= (int) $row['module_id'] ?>">Edit</a>
                  <a href="delete.php?id=<?= (int) $row['module_id'] ?>">Delete</a>
                </p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <p class="pages">
          <?php
          for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ['page' => $i];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($filter !== '') {
                  $linkParams['filter'] = $filter;
              }
              $url = 'index.php?' . http_build_query($linkParams) . '#modules';
              $current = $i === $page ? ' aria-current="page"' : '';
              echo '<a href="' . htmlspecialchars($url) . '"' . $current . '>' . $i . '</a> ';
          }
          ?>
        </p>
      </section>

      <section class="modules-section" id="beginner">
        <h2>Beginner Courses</h2>
        <?php if (!$beginnerRows): ?>
          <p>No records found.</p>
        <?php endif; ?>
        <div class="gallery">
          <?php foreach ($beginnerRows as $index => $course): ?>
            <article class="card">
              <?php if (!empty($course['image'])): ?>
                <img src="uploads/<?= rawurlencode($course['image']) ?>" alt="">
              <?php endif; ?>
              <div class="card-body">
                <h3><?= htmlspecialchars($course['module_title']) ?></h3>
                <p><?= htmlspecialchars($course['description'] ?? '') ?></p>
                <p class="meta">
                  <?= htmlspecialchars($course['level'] ?? '') ?> &middot;
                  <?= formatDuration((int) $course['duration_weeks']) ?>
                </p>
                <a href="#resources" class="card-link">Open module</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="modules-section" id="glance">
        <h2>Course at a glance</h2>
        <ul class="glance-list">
          <?php foreach ($summaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total-time">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section class="resources-section" id="resources">
        <h2>Resources</h2>

        <figure class="media-figure">
          <iframe width="560" height="315"
            src="https://www.youtube.com/embed/ghCbURMWBD8?start=0&amp;end=10"
            title="Note-taking tip" allowfullscreen></iframe>
          <figcaption>youtube video explaining how variable works</figcaption>
        </figure>

        <div class="audio-row">
          <h3>Sample Audios</h3>
          <figure>
            <audio controls>
              <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
              Your browser does not support the audio element.
            </audio>
            <figcaption>A sample audio of horse sound from w3schools.com</figcaption>
          </figure>
        </div>

        <div class="guide-list">
          <article class="guide">
            <h3>Study tips</h3>
            <ul>
              <li>Make a timetable</li>
              <li>Occasionally take breaks</li>
              <li>Review &amp; move on</li>
            </ul>
          </article>
          <article class="guide">
            <h3>other useful study platforms</h3>
            <ul>
              <li><a href="https://www.w3schools.com/" target="_blank" rel="noopener">w3schools</a></li>
              <li><a href="https://www.khanacademy.org" target="_blank" rel="noopener">Khan Academy</a></li>
            </ul>
          </article>
        </div>
      </section>

    </div>

    <aside id="about" class="about-card">
      <h2>About</h2>
      <p class="about-intro">
        This is a free place for students to learn at their own pace, with notes,
        videos and audio all in one spot.
      </p>

      <h3>We include</h3>
      <ul class="about-stats">
        <li><span>Updated Modules</span></li>
        <li><span>Free access for all</span></li>
        <li><span>Feel free to ask us about your queries</span></li>
      </ul>

      <div class="about-author">
        <p class="label">Built by</p>
        <p class="meta">Herald College Kathmandu</p>
      </div>
    </aside>

  </main>

  <footer id="foot">
    <p>Herald College Kathmandu</p>
    <p>Student Learning Platform</p>
    <small>Ankit Jarga Magar workshop 2</small>
  </footer>

</body>
</html>