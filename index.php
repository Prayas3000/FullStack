
<?php
// Task 5: Include the functions file
require_once 'functions.php';

// Task 5: Include it again to demonstrate require_once
// prevents the functions from being declared twice.
require_once 'functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>StudyHub.</h1>
    <p>Student Learning Resource Platform</p>
</header>

<nav>
    <a href="#home">Home</a>
    <a href="#courses">Courses</a>
    <a href="#resources">Resources</a>
    <a href="#media">Media</a>
</nav>

<main id="home">

    <section class="welcome">
        <h2>Learn. Explore. Grow.</h2>
        <p>Your simple space for learning and academic resources.</p>
    </section>

    <div class="layout">

        <div class="content">

            <?php
            // Task 2: Store course information in a PHP array

            $courses = [
                [
                    "title" => "Web Development",
                    "description" => "Learn HTML and CSS.",
                    "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400",
                    "alt" => "Student using laptop",
                    "category" => [
                        "Level" => "Beginner",
                        "Length" => "6 weeks"
                    ]
                ],

                [
                    "title" => "Programming",
                    "description" => "Learn coding and logic.",
                    "image" => "https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=400",
                    "alt" => "Programming code",
                    "category" => [
                        "Level" => "Intermediate",
                        "Length" => "8 weeks"
                    ]
                ],

                [
                    "title" => "Database Management",
                    "description" => "Learn database concepts and SQL.",
                    "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=400",
                    "alt" => "Database illustration",
                    "category" => [
                        "Level" => "Beginner",
                        "Length" => "4 weeks"
                    ]
                ]
            ];


            // Task 3 and Task 4: Use the functions from functions.php

            $beginnerCourses = getCoursesByLevel($courses, "Beginner");

            $courseSummaries = getCourseSummaries($courses);

            $totalWeeks = getTotalWeeks($courses);
            ?>


            <!-- Popular Courses: Display courses using foreach -->

            <section id="courses">
                <h2>Popular Courses</h2>

                <div class="cards">

                    <?php foreach ($courses as $course): ?>

                        <article>
                            <img
                                src="<?= htmlspecialchars($course["image"]) ?>"
                                alt="<?= htmlspecialchars($course["alt"]) ?>"
                            >

                            <h3>
                                <?= htmlspecialchars($course["title"]) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($course["description"]) ?>
                            </p>

                            <p>
                                Level:
                                <?= htmlspecialchars($course["category"]["Level"]) ?>
                            </p>

                            <p>
                                Length:
                                <?= htmlspecialchars($course["category"]["Length"]) ?>
                            </p>
                        </article>

                    <?php endforeach; ?>

                </div>
            </section>


            <!-- Display Beginner Courses using array_filter function -->

            <section>
                <h2>Beginner Courses</h2>

                <ul>
                    <?php foreach ($beginnerCourses as $course): ?>

                        <li>
                            <?= htmlspecialchars($course["title"]) ?>
                        </li>

                    <?php endforeach; ?>
                </ul>
            </section>


            <!-- Display Course Summaries using array_map function -->

            <section>
                <h2>Course Summaries</h2>

                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>

                        <li>
                            <?= htmlspecialchars($summary) ?>
                        </li>

                    <?php endforeach; ?>
                </ul>
            </section>


            <!-- Display Total Course Duration using array_reduce function -->

            <section>
                <h2>Total Course Duration</h2>

                <p>
                    Total duration of all courses:
                    <strong>
                        <?= htmlspecialchars(formatDuration($totalWeeks)) ?>
                    </strong>
                </p>
            </section>


            <!-- Useful Resources -->

            <section id="resources">
                <h2>Useful Resources</h2>

                <ul>
                    <li>
                        <a href="https://www.w3schools.com/html/">
                            HTML Tutorials
                        </a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/css/">
                            CSS Tutorials
                        </a>
                    </li>

                    <li>
                        <a href="https://developer.mozilla.org/">
                            MDN Documentation
                        </a>
                    </li>
                </ul>
            </section>


            <!-- Study Space -->

            <section>
                <h2>Study Space</h2>

                <figure>
                    <img
                        class="study-img"
                        src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800"
                        alt="Student studying with notebook"
                    >

                    <figcaption>
                        A peaceful environment helps learning.
                    </figcaption>
                </figure>
            </section>


            <!-- Learning Media -->

            <section id="media">
                <h2>Learning Media</h2>

                <video controls>
                    <source src="media/lesson.mp4" type="video/mp4">
                    Your browser does not support the video element.
                </video>

                <h3>Study Audio</h3>

                <audio controls>
                    <source src="media/study.mp3" type="audio/mpeg">
                    Your browser does not support the audio element.
                </audio>
            </section>

        </div>


        <!-- Sidebar -->

        <aside>
            <h2>Announcements</h2>

            <p>New Web Development workshop starts this week!</p>

            <h3>Study Tips</h3>

            <ul>
                <li>Practice daily.</li>
                <li>Take notes.</li>
                <li>Stay consistent.</li>
            </ul>
        </aside>

    </div>

</main>


<!-- Footer -->

<footer>
    <p>© 2026 StudyHub | Learn something new every day.</p>
</footer>

</body>
</html>
