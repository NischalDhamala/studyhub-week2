<?php
require_once 'functions.php';
require_once 'functions.php'; // Safe: require_once prevents duplicate definitions

$featuredCourses = [
    [
        "title" => "Web Development Basics",
        "description" => "Master semantic HTML5, responsive Flexbox, CSS Grid, and mobile-first layouts.",
        "image" => "https://images.unsplash.com/photo-1513258496099-48168024aec0?auto=format&fit=crop&w=900&q=80",
        "alt" => "Students studying with a laptop and notebook",
        "category" => [
            "Level" => "Beginner",
            "Length" => formatDuration(6),
            "weeks" => 6
        ]
    ],
    [
        "title" => "Core CS & Problem Solving",
        "description" => "Build strong logic with algorithms, debugging workflows, and structured exam notes.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=900&q=80",
        "alt" => "Developer working on code and problem notes",
        "category" => [
            "Level" => "Beginner",
            "Length" => formatDuration(5),
            "weeks" => 5
        ]
    ],
    [
        "title" => "PHP & Dynamic Web Systems",
        "description" => "Structure arrays, reusable functions, and server-rendered templates cleanly.",
        "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=900&q=80",
        "alt" => "Code editor displayed on a laptop screen",
        "category" => [
            "Level" => "Intermediate",
            "Length" => formatDuration(8),
            "weeks" => 8
        ]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>StudyHub — Student Learning Platform</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; }
    :root {
      --bg: #f1f5f9;
      --surface: #ffffff;
      --text: #0f172a;
      --muted: #475569;
      --border: #e2e8f0;
      --primary: #2563eb;
      --primary-dark: #1d4ed8;
    }
    body {
      margin: 0;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      background: var(--bg);
      color: var(--text);
      line-height: 1.6;
    }
    header {
      position: sticky;
      top: 0;
      z-index: 10;
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(8px);
      border-bottom: 1px solid var(--border);
    }
    .header-inner {
      max-width: 1140px;
      margin: 0 auto;
      padding: 0.9rem 1.25rem;
      display: flex;
      flex-direction: column;
      gap: 0.65rem;
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 0.55rem;
      font-size: 1.35rem;
      font-weight: 800;
      margin: 0;
      letter-spacing: -0.02em;
      color: var(--text);
    }
    .brand-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: var(--primary);
      display: inline-block;
    }
    nav ul {
      display: flex;
      flex-wrap: wrap;
      gap: 1.1rem;
      list-style: none;
      margin: 0;
      padding: 0;
    }
    nav a {
      text-decoration: none;
      color: var(--muted);
      font-weight: 600;
      font-size: 0.95rem;
      transition: color 0.2s ease;
    }
    nav a:hover, nav a:focus-visible { color: var(--primary); }

    .hero {
      background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
      color: #fff;
      padding: 2.5rem 1.25rem;
    }
    .hero-inner {
      max-width: 1140px;
      margin: 0 auto;
    }
    .hero h2 {
      margin: 0 0 0.4rem;
      font-size: clamp(1.5rem, 3vw, 2.15rem);
      letter-spacing: -0.02em;
    }
    .hero p {
      margin: 0;
      color: #cbd5e1;
      max-width: 620px;
      font-size: 1rem;
    }

    .layout {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1.5rem;
      max-width: 1140px;
      margin: 1.75rem auto;
      padding: 0 1.25rem;
    }
    main { display: flex; flex-direction: column; gap: 1.5rem; }
    section, aside {
      background: var(--surface);
      padding: 1.35rem;
      border-radius: 14px;
      border: 1px solid var(--border);
      box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .section-head {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      gap: 0.75rem;
      margin-bottom: 1rem;
    }
    .section-head h2 {
      margin: 0;
      font-size: 1.25rem;
      letter-spacing: -0.01em;
    }
    .count-pill {
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--muted);
      background: var(--bg);
      padding: 0.2rem 0.65rem;
      border-radius: 999px;
    }

    .cards {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1.15rem;
    }
    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 12px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .card:hover {
      transform: translateY(-3px);
      border-color: #93c5fd;
      box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
    }
    .card img {
      width: 100%;
      height: 170px;
      object-fit: cover;
      display: block;
    }
    .card-body {
      padding: 1rem;
      display: flex;
      flex-direction: column;
      flex: 1;
    }
    .card-body h3 {
      margin: 0 0 0.45rem;
      font-size: 1.08rem;
    }
    .card-body p {
      margin: 0 0 1rem;
      color: var(--muted);
      font-size: 0.92rem;
      flex: 1;
    }
    .meta {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 0.5rem;
      padding-top: 0.75rem;
      border-top: 1px solid var(--border);
    }
    .badge {
      font-size: 0.78rem;
      font-weight: 700;
      padding: 0.22rem 0.65rem;
      border-radius: 999px;
    }
    .badge-beginner { background: #dcfce7; color: #166534; }
    .badge-intermediate { background: #fef3c7; color: #92400e; }
    .duration {
      font-size: 0.84rem;
      font-weight: 600;
      color: var(--muted);
    }

    .glance-list {
      list-style: none;
      margin: 0 0 1rem;
      padding: 0;
      display: grid;
      gap: 0.6rem;
    }
    .glance-list li {
      padding: 0.65rem 0.9rem;
      background: #f8fafc;
      border: 1px solid var(--border);
      border-radius: 9px;
      font-weight: 500;
      font-size: 0.95rem;
    }
    .total-box {
      margin: 0;
      padding: 0.85rem 1rem;
      background: #eff6ff;
      border: 1px solid #bfdbfe;
      border-radius: 10px;
      color: var(--primary-dark);
      font-weight: 700;
      font-size: 0.98rem;
    }

    aside h2 { margin: 0 0 0.75rem; font-size: 1.15rem; }
    aside ul { margin: 0; padding-left: 1.15rem; color: var(--muted); display: grid; gap: 0.55rem; font-size: 0.92rem; }
    code { background: #f1f5f9; padding: 0.12rem 0.35rem; border-radius: 5px; font-size: 0.85em; color: #0f172a; }

    footer {
      background: #0f172a;
      color: #94a3b8;
      text-align: center;
      padding: 1.25rem;
      margin-top: 2.5rem;
      font-size: 0.88rem;
    }

    @media (min-width: 768px) {
      .header-inner { flex-direction: row; justify-content: space-between; align-items: center; }
      .cards { grid-template-columns: repeat(2, 1fr); }
    }
    @media (min-width: 1024px) {
      .layout { grid-template-columns: 2.6fr 1fr; align-items: start; }
      aside { position: sticky; top: 4.5rem; }
    }
  </style>
</head>
<body>
  <header>
    <div class="header-inner">
      <h1 class="brand"><span class="brand-dot"></span> StudyHub</h1>
      <nav aria-label="Main">
        <ul>
          <li><a href="#courses">Featured Courses</a></li>
          <li><a href="#beginner">Beginner Track</a></li>
          <li><a href="#glance">At a Glance</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <div class="hero">
    <div class="hero-inner">
      <h2>Structured Learning Modules</h2>
      <p>Explore curated computer science and web development courses organized by skill level and weekly study duration.</p>
    </div>
  </div>

  <div class="layout">
    <main>
      <section id="courses">
        <div class="section-head">
          <h2>Featured Courses</h2>
          <span class="count-pill"><?= count($featuredCourses) ?> courses</span>
        </div>
        <div class="cards">
          <?php foreach ($featuredCourses as $course): ?>
            <?php $isBeginner = $course["category"]["Level"] === "Beginner"; ?>
            <article class="card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" />
              <div class="card-body">
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <div class="meta">
                  <span class="badge <?= $isBeginner ? 'badge-beginner' : 'badge-intermediate' ?>">
                    <?= htmlspecialchars($course["category"]["Level"]) ?>
                  </span>
                  <span class="duration"><?= htmlspecialchars($course["category"]["Length"]) ?></span>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <div class="section-head">
          <h2>Beginner Courses</h2>
          <span class="count-pill"><?= count($beginnerCourses) ?> courses</span>
        </div>
        <div class="cards">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= htmlspecialchars($course["image"]) ?>" alt="<?= htmlspecialchars($course["alt"]) ?>" />
              <div class="card-body">
                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                <p><?= htmlspecialchars($course["description"]) ?></p>
                <div class="meta">
                  <span class="badge badge-beginner"><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                  <span class="duration"><?= htmlspecialchars($course["category"]["Length"]) ?></span>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <div class="section-head">
          <h2>Course at a Glance</h2>
        </div>
        <ul class="glance-list">
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total-box">Total study time: <?= $totalWeeks ?> weeks</p>
      </section>
    </main>

  <aside>
      <h2>Announcements</h2>
      <ul>
        <li>Week 2 PHP &amp; dynamic arrays workshop active now.</li>
        <li>Complete the Beginner track before moving to PHP &amp; Dynamic Web Systems.</li>
        <li>Check <strong>Course at a Glance</strong> below to plan your weekly study hours.</li>
      </ul>
    </aside>
  </div>

  <footer>StudyHub &copy; 2026 &middot; Student Learning Resource Platform</footer>
</body>
</html>