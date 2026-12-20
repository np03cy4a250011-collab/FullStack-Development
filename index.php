<?php
require __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

// Get categories
$stmt = $pdo->prepare('SELECT * FROM categories');
$stmt->execute();
$categories = $stmt->fetchAll();

// Search and filter conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'resources.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '' && filter_var($filter, FILTER_VALIDATE_INT) !== false) {
    $where[] = 'resources.category_id = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

// Count resources
$count = $pdo->prepare(
    'SELECT COUNT(*) FROM resources' . $whereSql
);
$count->execute($params);

$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Get resources
$sql = 'SELECT
            resources.resource_id,
            resources.title,
            resources.description,
            resources.image,
            resources.alt_text,
            resources.length_weeks,
            categories.category_name,
            levels.level_name
        FROM resources
        INNER JOIN categories
            ON resources.category_id = categories.category_id
        INNER JOIN levels
            ON resources.level_id = levels.level_id'
        . $whereSql .
        ' ORDER BY resources.resource_id DESC
          LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$resources = $stmt->fetchAll();

// Get beginner courses
$stmt = $pdo->prepare(
    'SELECT
        resources.resource_id,
        resources.title,
        resources.description,
        resources.image,
        resources.alt_text,
        resources.length_weeks,
        categories.category_name,
        levels.level_name
    FROM resources
    INNER JOIN categories
        ON resources.category_id = categories.category_id
    INNER JOIN levels
        ON resources.level_id = levels.level_id
    WHERE levels.level_name = :level'
);
$stmt->execute(['level' => 'Beginner']);
$beginnerCourses = $stmt->fetchAll();

// Calculate total study weeks
$stmt = $pdo->prepare(
    'SELECT SUM(length_weeks) AS total_weeks
     FROM resources'
);
$stmt->execute();
$totalWeeks = $stmt->fetch()['total_weeks'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- HEADER & NAVIGATION -->
  <header>
    <div class="branding">
      <h1>StudyVault</h1>
      <p>Student Learning &amp; Academic Platform</p>
    </div>

    <nav>
      <ul>
        <li><a href="#about">About</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#modules">Modules</a></li>
        <li><a href="#multimedia">Multimedia</a></li>
        <li><a href="#contact">Contact</a></li>
        <li><a href="register.php">Register</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </header>

  <!-- MAIN CONTAINER -->
  <div class="container">

    <!-- MAIN CONTENT -->
    <main>

      <!-- Hero / About -->
      <section id="about" class="hero">
        <h2>Welcome to Your Academic Hub</h2>
        <p>Access curated lecture notes, interactive media tutorials, code repositories, and reference guides designed to support your computing coursework.</p>
      </section>

      <!-- Resource Cards -->
      <section id="resources">
        <h2>Featured Resources</h2>

        <!-- Search and Filter -->
        <form method="get" action="index.php">
            <input type="search" name="q"
                placeholder="Search resources..."
                value="<?= htmlspecialchars($search) ?>">

            <select name="filter">
                <option value="">All Categories</option>

                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['category_id'] ?>"
                        <?= $filter == $category['category_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['category_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Search</button>
            <a href="index.php">Reset</a>
        </form>

        <div class="resource-grid">
            <?php if (!$resources): ?>
                <p>No records found.</p>
            <?php endif; ?>

            <?php foreach ($resources as $resource): ?>
                <article class="card">
                    <?php if (!empty($resource['image'])): ?>
                        <img
                            src="uploads/<?= rawurlencode($resource['image']) ?>"
                            alt="<?= htmlspecialchars($resource['alt_text']) ?>"
                        >
                    <?php endif; ?>

                    <h3><?= htmlspecialchars($resource['title']) ?></h3>

                    <p><?= htmlspecialchars($resource['description']) ?></p>

                    <div class="card-bottom">
                        <span><?= htmlspecialchars($resource['category_name']) ?></span>
                        <span><?= htmlspecialchars($resource['level_name']) ?></span>
                        <span><?= (int) $resource['length_weeks'] ?> weeks</span>
                    </div>

                    <div class="card-actions">
                        <a href="edit.php?id=<?= (int) $resource['resource_id'] ?>">Edit</a>
                        <a href="delete.php?id=<?= (int) $resource['resource_id'] ?>">Delete</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php
                $linkParams = ['page' => $i];

                if ($search !== '') {
                    $linkParams['q'] = $search;
                }

                if ($filter !== '') {
                    $linkParams['filter'] = $filter;
                }

                $url = 'index.php?' . http_build_query($linkParams);
                ?>

                <a href="<?= htmlspecialchars($url) ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
      </section>

      <!-- Beginner Courses -->
      <section>
        <h2>Beginner Courses</h2>
        <div class="Beginner">
            <?php if (!$beginnerCourses): ?>
                <p>No beginner courses found.</p>
            <?php endif; ?>

            <?php foreach ($beginnerCourses as $resource): ?>
                <article class="card">
                    <?php if (!empty($resource['image'])): ?>
                        <img
                            src="uploads/<?= rawurlencode($resource['image']) ?>"
                            alt="<?= htmlspecialchars($resource['alt_text']) ?>"
                        >
                    <?php endif; ?>

                    <h3><?= htmlspecialchars($resource['title']) ?></h3>
                    <p><?= htmlspecialchars($resource['description']) ?></p>

                    <div class="card-bottom">
                        <span><?= htmlspecialchars($resource['category_name']) ?></span>
                        <span><?= htmlspecialchars($resource['level_name']) ?></span>
                        <span><?= (int) $resource['length_weeks'] ?> weeks</span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
      </section>

      <!-- Course Modules -->
      <section id="modules">
        <h2>Course at a glance</h2>
        <ul class="courselist">
            <?php foreach ($resources as $resource): ?>
                <li class="listcard">
                    <?= htmlspecialchars($resource['title']) ?>
                    (<?= (int) $resource['length_weeks'] ?> weeks)
                </li>
            <?php endforeach; ?>

            <li class="listcard">
                <p>Total study time: <?= (int) $totalWeeks ?> weeks</p>
            </li>
        </ul>
      </section>

      <!-- Multimedia -->
      <section id="multimedia">
        <h2>Multimedia Learning Materials</h2>
        <div class="multimedia-container">

          <figure>
            <img src="images.jpeg" alt="Client server architecture diagram" />
            <figcaption>Figure 1: High-level overview of web client-server communication.</figcaption>
          </figure>

          <div class="media-block">
            <h3>Video Tutorial: Mastering Flexbox</h3>
            <video width="320px" height="150px" controls>
              <source src="vdo.mp4" type="video/mp4" />
              Your browser does not support the video tag.
            </video>
          </div>

          <div class="media-block">
            <h3>Audio Briefing: Responsive Design Concepts</h3>
            <audio controls>
              <source src="audio.mp3" type="audio/mpeg" />
              Your browser does not support the audio element.
            </audio>
          </div>

        </div>
      </section>

    </main>

    <!-- SIDEBAR -->
    <section>
      <div class="widget">
        <h3>Quick Links</h3>
        <ul class="announcements-list">
          <li><a href="https://heraldcollege.edu.np">Herald Portal</a></li>
          <li><a href="https://archive.org">Internet Archive</a></li>
          <li><a href="https://www.manageengine.com">Helpdesk Support</a></li>
        </ul>
      </div>
    </section>

  </div>

  <!-- FOOTER -->
  <footer>
    <div class="footer-content">
      <div class="footer-col">
        <h4>StudyVault</h4>
        <p>A responsive academic platform created for the students.</p>
      </div>

      <div class="footer-col">
        <h4>Navigation</h4>
        <ul>
          <li><a href="#about">About</a></li>
          <li><a href="#resources">Resources</a></li>
          <li><a href="#modules">Modules</a></li>
        </ul>
      </div>

      <div class="footer-col" id="contact">
        <h4>Contact</h4>
        <p>Email: student@heraldcollege.edu.np</p>
        <p>Herald College Kathmandu</p>
      </div>
    </div>

    <div class="copyright">
      <p>&copy; 2026 Student Learning Resource Platform</p>
    </div>
  </footer>

</body>
</html>
