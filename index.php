<?php
  $resources = [
    [
      "title" => "Frotend Web Dev",
      "description" => "Master modern web layout engines using semantic HTML5, Flexbox, and CSS Grid.",
      "image" => "web dev.jpg",
      "alt" => "web dev img",
      "category" => "Documentation",
      "level" => "Expert",
      "length" => "2 weeks"
    ],
    [
      "title" => "Data Structures",
      "description" => "Deep dive into arrays, linked lists, and algorithms with step-by-step examples.",
      "image" => "datastructure.jpg",
      "alt" => "data strutcure img",
      "category" => "Guide",
      "level" => "Intermediate",
      "length" => "7 weeks"

    ],
    [
      "title" => "Database Systems",
      "description" => "Understand relational data modeling, normalization, and essential SQL queries.",
      "image" => "database.jpg",
      "alt" => "data base img",
      "category" => "Practice",
      "level" => "Expert",
      "length" => "5 weeks"

    ],
    [
      "title" => "Full Stack Development",
      "description" => "Full stack development is building both the frontend and backend of an application.",
      "image" => "fullstack.jpeg",
      "alt" => "full stack img",
      "category" => "Documentation",
      "level" => "Beginner",
      "length" => "3 weeks"
    ],
    [
      "title" => "Cyber Security",
      "description" => "Cybersecurity is the practice of protecting computer systems and data from unauthorized access.",
      "image" => "cybersecurity.jpeg",
      "alt" => "cyber security img",
      "category" => "Guide",
      "level" => "Intermediate",
      "length" => "6 weeks"

    ],
    [
      "title" => "Networking Fundamentals",
      "description" => "Computer networking is the practice of connecting computers so they can communicate and exchange data.",
      "image" => "networking.jpeg",
      "alt" => "networking img",
      "category" => "Practice",
      "level" => "Beginner",
      "length" => "9 weeks"

    ]
  ];
  $beginnerCourses = array_filter(
  $resources,
  fn($course) => $course["level"] === "Beginner"
);

  $courseSummaries = array_map(
  fn($course) => $course["title"] . " (" . $course["length"] . ")",
  $resources
);

  $totalWeeks = array_reduce(
  $resources,
  fn($total, $course) => $total + (int) $course["length"],
  0
);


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
      </ul>
    </nav>
  </header>

  <!-- MAIN CONTAINER (CSS GRID) -->
  <div class="container">
    
    <!-- MAIN CONTENT AREA -->
    <main>
      
      <!-- Section: Hero / About -->
      <section id="about" class="hero">
        <h2>Welcome to Your Academic Hub</h2>
        <p>Access curated lecture notes, interactive media tutorials, code repositories, and reference guides designed to support your computing coursework.</p>
      </section>

      <!-- Section: Resource Cards -->
      <section id="resources">
        <h2>Featured Resources</h2>
        <div class="resource-grid">
          <?php foreach ($resources as $resource): ?>
            <article class="card">
              <img src="<?= $resource["image"] ?>" alt="<?= $resource["alt"] ?>">
              <h3><?= $resource["title"] ?></h3>
              <p><?= $resource["description"] ?></p>
              <div class="card-bottom">
                <span><?= $resource["category"] ?></span>
                <span><?= $resource["level"] ?></span>
                <span><?= $resource["length"] ?></span>
            </div>
            </article>
          <?php endforeach; ?>

        </div>
      </section>

      <!-- Section: Beginner Courses -->
      <section>
        <h2> Beginner Courses </h2>
        <div class= "Beginner">
        <?php foreach ($beginnerCourses as $resource): ?>
            <article class="card">
              <img src="<?= $resource["image"] ?>" alt="<?= $resource["alt"] ?>">
              <h3><?= $resource["title"] ?></h3>
              <p><?= $resource["description"] ?></p>
              <div class="card-bottom">
                <span><?= $resource["category"] ?></span>
                <span><?= $resource["level"] ?></span>
                <span><?= $resource["length"] ?></span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Section: Course Modules -->
      <section id="modules">
        <h2>Course at a glance</h2>
        <ul class="courselist">
          <?php foreach ($courseSummaries as $course): ?>
            <li class= "listcard"> <?= $course ?></li>
          <?php endforeach; ?>
          <li class="listcard">
            <?= "<p> Total study time: " . $totalWeeks . " weeks</p>" ?>
          </li>
        </ul>
      </section>

      <!-- Section: Multimedia -->
      <section id="multimedia">
        <h2>Multimedia Learning Materials</h2>
        <div class="multimedia-container">

          <!-- Figure and Figcaption -->
          <figure>
            <img src="images.jpeg" alt="Client server architecture diagram" />
            <figcaption>Figure 1: High-level overview of web client-server communication.</figcaption>
          </figure>

          <!-- HTML5 Video -->
          <div class="media-block">
            <h3>Video Tutorial: Mastering Flexbox</h3>
            <video width="320px" height="150px" controls>
              <source src="vdo.mp4" type="video/mp4" />
              Your browser does not support the video tag.
            </video>
          </div>

          <!-- HTML5 Audio -->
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