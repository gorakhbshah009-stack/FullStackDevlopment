<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "HTML & Web Development Basics",
        "description" => "Learn how to build web pages using HTML and understand the structure of a website.",
        "image" => "images/html.svg",
        "alt" => "HTML code displayed on a computer screen",
        "category" => [
            "Name" => "Web Development",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "CSS Styling and Layout",
        "description" => "Learn how to style websites with colours, fonts, Flexbox and CSS Grid.",
        "image" => "images/css.svg",
        "alt" => "CSS styling illustration",
        "category" => [
            "Name" => "Web Development",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ],
    [
        "title" => "JavaScript Programming",
        "description" => "Understand variables, functions, events and interactive web pages with JavaScript.",
        "image" => "images/javascript.svg",
        "alt" => "JavaScript programming illustration",
        "category" => [
            "Name" => "Programming",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "PHP and Backend Development",
        "description" => "Learn server-side programming, PHP arrays, functions and dynamic websites.",
        "image" => "images/php.svg",
        "alt" => "PHP programming illustration",
        "category" => [
            "Name" => "Backend Development",
            "Level" => "Intermediate",
            "Length" => "7 weeks"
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub | Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <div class="container nav-container">
            <a class="logo" href="index.php">Learn<span>Hub</span></a>
            <nav aria-label="Main navigation">
                <a href="#home">Home</a>
                <a href="#courses">Courses</a>
                <a href="#beginner">Beginner</a>
                <a href="#overview">Overview</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero" id="home">
            <div class="container hero-content">
                <p class="eyebrow">STUDENT LEARNING RESOURCE PLATFORM</p>
                <h1>Learn new skills.<br><span>Build your future.</span></h1>
                <p>Explore useful courses and learning resources to improve your knowledge and practical skills.</p>
                <a class="primary-button" href="#courses">Explore courses</a>
            </div>
        </section>

        <section class="section container" id="courses">
            <div class="section-heading">
                <p class="eyebrow">START LEARNING</p>
                <h2>Featured Courses</h2>
                <p>Choose a course and start developing your skills.</p>
            </div>

            <div class="course-grid">
                <?php foreach ($featuredCourses as $course): ?>
                    <article class="course-card">
                        <img src="<?= htmlspecialchars($course["image"]) ?>"
                             alt="<?= htmlspecialchars($course["alt"]) ?>">
                        <div class="card-content">
                            <span class="category"><?= htmlspecialchars($course["category"]["Name"]) ?></span>
                            <h3><?= htmlspecialchars($course["title"]) ?></h3>
                            <p><?= htmlspecialchars($course["description"]) ?></p>
                            <div class="course-details">
                                <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                                <span><?= htmlspecialchars($course["category"]["Length"]) ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section beginner-section" id="beginner">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">LEARN STEP BY STEP</p>
                    <h2>Beginner Courses</h2>
                    <p>These courses are suitable for students who are starting out.</p>
                </div>

                <div class="course-grid">
                    <?php foreach ($beginnerCourses as $course): ?>
                        <article class="course-card">
                            <img src="<?= htmlspecialchars($course["image"]) ?>"
                                 alt="<?= htmlspecialchars($course["alt"]) ?>">
                            <div class="card-content">
                                <span class="category"><?= htmlspecialchars($course["category"]["Name"]) ?></span>
                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>
                                <div class="course-details">
                                    <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>
                                    <span><?= htmlspecialchars(formatDuration((int) $course["category"]["Length"])) ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="section container" id="overview">
            <div class="section-heading">
                <p class="eyebrow">COURSE INFORMATION</p>
                <h2>Course at a Glance</h2>
                <p>A quick overview of all available courses and their lengths.</p>
            </div>

            <div class="overview-panel">
                <ul class="summary-list">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="total-box">
                    <span>Total study time</span>
                    <strong><?= $totalWeeks ?> weeks</strong>
                    <small>Combined length of all featured courses</small>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p><strong>LearnHub</strong> – Student Learning Resource Platform</p>
            <p>&copy; <?= date("Y") ?> LearnHub. Created for the 5CS045 Week 2 Workshop.</p>
        </div>
    </footer>
</body>
</html>
