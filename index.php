<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "Web Development",
      "description" => "Learn HTML & CSS from basics",
      "image" => "https://imgs.search.brave.com/NkTw8y6VOAP2mgdQzuup-mdSA36JvzysYJ0jSsFRwk0/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tZWRp/YS5nZXR0eWltYWdl/cy5jb20vaWQvMjIy/NDQ1MzU3Mi9waG90/by9jb21wdXRlci1w/cm9ncmFtbWVycy13/b3JraW5nLXRvZ2V0/aGVyLW9uLWEtc29m/dHdhcmUtcHJvamVj/dC5qcGc_cz02MTJ4/NjEyJnc9MCZrPTIw/JmM9OHNYcFpvdFc5/bF9veGpwOGhWUmVf/bC1xNmRZejkweUJX/eGFFUUU5N2JUVT0",
      "alt" => "study materials",
      "category" => [
        "Level" => "Beginner",
        "Length" => 6
      ]
    ],
    [
      "title" => "Maths",
      "description" => "Short exercises on statistics and probability.",
      "image" => "https://imgs.search.brave.com/XwtpkSwl7_FrO-dGSLawPOX18ZmOvYR4FSdnWGhPt8k/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly9tZWRp/YS5pc3RvY2twaG90/by5jb20vaWQvNDY3/NzgyNDIzL3Bob3Rv/L2JsYWNrYm9hcmQu/anBnP3M9NjEyeDYx/MiZ3PTAmaz0yMCZj/PVJwbndDQjY5Y2hF/RmlmWDhjLVFfeVBn/aWczejB4NjlVYmNk/OVlKZGFvZlk9",
      "alt" => "Bar chart representing maths",
      "category" => [
        "Level" => "Beginner",
        "Length" => 4
      ]
    ],
    [
      "title" => "Science",
      "description" => "Motion, forces and energy explained with diagrams.",
      "image" => "https://imgs.search.brave.com/BFWyzFJA_zOaNuTIyYbg5Rr4IceuD0qGV5CMNp_Y0Qs/rs:fit:860:0:0:0/g:ce/aHR0cHM6Ly90NC5m/dGNkbi5uZXQvanBn/LzAyLzQ2Lzc3LzI5/LzM2MF9GXzI0Njc3/Mjk2Ml9xSEpzVHVj/aXJBU1I0RDc3RWho/ZE1EWXFWZ01LcXdQ/Vy5qcGc",
      "alt" => "Flask and atom representing science",
      "category" => [
        "Level" => "Intermediate",
        "Length" => 5
      ]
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
        <div class="gallery">
          <?php foreach ($featuredCourses as $index => $course): ?>
            <article class="card<?= $index === 0 ? ' feature' : '' ?>">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-body">
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <p class="meta">
                  <?= $course["category"]["Level"] ?> &middot;
                  <?= formatDuration($course["category"]["Length"]) ?>
                </p>
                <a href="#resources" class="card-link">Open module</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="modules-section" id="beginner">
        <h2>Beginner Courses</h2>
        <div class="gallery">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <div class="card-body">
                <h3><?= $course["title"] ?></h3>
                <p><?= $course["description"] ?></p>
                <p class="meta">
                  <?= $course["category"]["Level"] ?> &middot;
                  <?= formatDuration($course["category"]["Length"]) ?>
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
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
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