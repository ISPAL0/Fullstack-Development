<?php
<<<<<<< HEAD
require __DIR__ . '/session_config.php';
=======
>>>>>>> 72be024bf4e7245cd9f3f6acc4fb15419071ad20
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search  = trim($_GET['q'] ?? '');
$filter  = trim($_GET['filter'] ?? '');
$page    = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;
$where   = [];
$params  = [];

if ($search !== '') {
  $where[] = 'm.title LIKE :search';
  $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
  $where[] = 'm.level = :filter';
  $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM studyhub_courses m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalPages = max(1, (int) ceil((int) $count->fetchColumn() / $perPage));
$page   = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare('SELECT m.id, m.title, m.description, m.level, m.weeks, m.tag, m.link, m.image'
  . $fromSql . $whereSql . ' ORDER BY m.id DESC LIMIT :limit OFFSET :offset');
foreach ($params as $key => $value) {
  $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

require __DIR__ . '/header.php';
?>

  <div class="page-layout">
    <main>
      <section class="hero">
        <div class="hero-text">
          <h2>Master Full-Stack Development</h2>
          <p>Access curated lecture notes, code references, video walkthroughs, and audio summaries designed for undergraduate Computer Science students.</p>
          <a href="#modules" class="btn">Browse Modules</a>
        </div>
        <figure class="hero-figure">
          <img src="https://picsum.photos/seed/codingdesk/600/360" alt="Laptop displaying HTML and CSS code on a study desk">
          <figcaption>Weekly hands-on labs build real-world full-stack skills.</figcaption>
        </figure>
      </section>

      <section id="modules" class="content-section">
        <h2>Core Modules</h2>
        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search by title" value="<?= e($search) ?>">
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach (LEVELS as $level): ?>
              <option <?= $filter === $level ? 'selected' : '' ?>><?= $level ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <?php if (!$rows): ?><p>No records found.</p><?php endif; ?>
        <div class="card-grid">
          <?php foreach ($rows as $row): ?>
            <article class="card">
              <?php if (!empty($row['image'])): ?>
                <img src="uploads/<?= rawurlencode($row['image']) ?>" alt="<?= e($row['title']) ?>">
              <?php endif; ?>
              <div class="card-body">
                <span class="tag"><?= e($row['tag']) ?></span>
                <h3><?= e($row['title']) ?></h3>
                <p><?= e($row['description']) ?></p>
                <p class="course-meta"><?= e($row['level']) ?> · <?= e(formatDuration($row['weeks'])) ?></p>
                <?php if (!empty($row['link'])): ?>
                  <a href="<?= e($row['link']) ?>" target="_blank" rel="noopener">Open docs &rarr;</a>
                <?php endif; ?>
                <div class="card-actions">
                  <a href="edit.php?id=<?= (int) $row['id'] ?>">Edit</a>
                  <a href="delete.php?id=<?= (int) $row['id'] ?>">Delete</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <div class="pages">
          <?php for ($i = 1; $i <= $totalPages; $i++):
            $link = ['page' => $i];
            if ($search !== '') $link['q'] = $search;
            if ($filter !== '') $link['filter'] = $filter; ?>
            <a class="<?= $i === $page ? 'current' : '' ?>" href="<?= e('index.php?' . http_build_query($link) . '#modules') ?>"><?= $i ?></a>
          <?php endfor; ?>
        </div>
      </section>

      <section id="resources" class="content-section">
        <h2>Quick Study Guides</h2>
        <div class="resource-flex">
          <article class="resource-box">
            <h3>HTML5 Semantic Checklist</h3>
            <ul>
              <li>Use <code>&lt;header&gt;</code>, <code>&lt;nav&gt;</code>, <code>&lt;main&gt;</code>, and <code>&lt;footer&gt;</code> for landmarks.</li>
              <li>Group related content with <code>&lt;section&gt;</code> and standalone items with <code>&lt;article&gt;</code>.</li>
              <li>Reserve <code>&lt;div&gt;</code> strictly for styling wrappers.</li>
            </ul>
          </article>
          <article class="resource-box">
            <h3>Flexbox vs. CSS Grid</h3>
            <ul>
              <li><strong>Flexbox:</strong> Best for 1D layouts (navbars, button rows, centering).</li>
              <li><strong>CSS Grid:</strong> Best for 2D layouts (card galleries, page shells with sidebars).</li>
              <li><strong>Mobile-First:</strong> Style for small screens first, then add <code>min-width</code> media queries.</li>
            </ul>
          </article>
        </div>
      </section>

      <section id="media" class="content-section">
        <h2>Multimedia Learning Hub</h2>
        <div class="media-grid">
          <article class="media-card">
            <h3>Video Tutorial: Responsive Design Basics</h3>
            <p>Watch this short sample clip demonstrating video embedding with native browser controls.</p>
            <video controls width="100%">
              <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
              Your browser does not support the HTML5 video element.
            </video>
          </article>

          <article class="media-card">
            <h3>Audio Summary: Week 1 Key Takeaways</h3>
            <p>Listen to the quick audio recap covering semantic tags, Flexbox, and Grid.</p>
            <audio controls>
              <source src="https://www.w3schools.com/html/horse.mp3" type="audio/mpeg">
              Your browser does not support the HTML5 audio element.
            </audio>
          </article>
        </div>
      </section>
    </main>

    <aside id="announcements" class="sidebar">
      <section class="sidebar-block">
        <h2>Announcements</h2>
        <ul>
          <li><strong>Week 4 Workshop:</strong> PHP, PDO and MySQL CRUD. Deploy to <code>~/workshops/week4/</code>.</li>
          <li><strong>Week 2 Workshop:</strong> PHP arrays, loops and functions. Deploy to <code>~/workshops/week2/</code>.</li>
          <li><strong>Week 1 Workshop:</strong> Deploy to <code>~/workshops/week1/</code> and push to GitHub.</li>
          <li><strong>Homework:</strong> Complete Flexbox Froggy (1–24) and CSS Grid Garden (1–28).</li>
          <li><strong>Week 7 Exam:</strong> Practical MySQL + PHP assessment (30%).</li>
        </ul>
      </section>

      <section class="sidebar-block">
        <h2>Useful Links</h2>
        <ul class="link-list">
          <li><a href="https://developer.mozilla.org/" target="_blank" rel="noopener">MDN Web Docs</a></li>
          <li><a href="https://www.php.net/manual/en/ref.array.php" target="_blank" rel="noopener">PHP Array Functions</a></li>
          <li><a href="https://www.w3schools.com/css/" target="_blank" rel="noopener">W3Schools CSS</a></li>
          <li><a href="https://flexboxfroggy.com/" target="_blank" rel="noopener">Flexbox Froggy</a></li>
          <li><a href="https://cssgridgarden.com/" target="_blank" rel="noopener">CSS Grid Garden</a></li>
        </ul>
      </section>
    </aside>
  </div>

<?php require __DIR__ . '/footer.php'; ?>
