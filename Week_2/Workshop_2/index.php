
<?php

require_once 'functions.php';

$courses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript to build website.",
        "category" => [
            "Name" => "Programming",
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],
    [
        "title" => "Database Management",
        "description" => "Learn how to store, organize and manage data.",
        "category" => [
            "Name" => "Database",
            "Level" => "Intermediate",
            "Length" => "8 weeks"
        ]
    ],
    [
        "title" => "Programming",
        "description" => "Develop problem-solving skills through coding.",
        "category" => [
            "Name" => "Coding",
            "Level" => "Beginner",
            "Length" => "5 weeks"
        ]
    ]
];

// Task 3: Built-in Array Functions

$beginnerCourses = getCoursesByLevel($courses, "Beginner");

$courseSummaries = getCourseSummaries($courses);

$totalWeeks = getTotalWeeks($courses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Platform | LearnMore</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>LearnMore</h1>
        <p>Your chance to Better Version</p>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#multimedia">Multimedia</a>
            <a href="#resources">Resources</a>
            <a href="#about">About</a>
        </nav>
    </header>

    <main id="home">

        <section>
            <h2>Welcome to LearnMore to Earn</h2>
            <p>
                Learnmore helps students discover useful learning
                resources, improve their skills and achieve their
                academic goals.
            </p>
        </section>

        <section id="courses">
            <h2>Popular Courses</h2>

            <?php foreach ($courses as $course): ?>

                <article>
                    <h3>
                        <?= htmlspecialchars($course["title"]) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course["description"]) ?>
                    </p>

                    <span>
                        <?= htmlspecialchars($course["category"]["Name"]) ?>
                    </span>
                </article>

            <?php endforeach; ?>

        </section>

        <!-- Task 3.1: Beginner Courses -->

        <section id="beginner-courses">
            <h2>Beginner Courses</h2>

            <?php foreach ($beginnerCourses as $course): ?>

                <article>
                    <h3>
                        <?= htmlspecialchars($course["title"]) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($course["description"]) ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </section>

        <!-- Task 3.2: Course at a Glance -->

        <section id="course-glance">
            <h2>Course at a Glance</h2>

            <ul>
                <?php foreach ($courseSummaries as $summary): ?>
                    <li>
                        <?= htmlspecialchars($summary) ?>
                    </li>
                <?php endforeach; ?>
            </ul>

        </section>

        <!-- Task 3.3: Total Study Time -->

        <section id="study-time">
            <p>
    Total study time:
    <?= formatDuration($totalWeeks) ?>
</p>

        </section>

        <section id="multimedia">

            <h2>Multimedia Learning</h2>

            <p>
                Explore visual learning materials and multimedia
                resources to make studying more interesting.
            </p>

            <figure>
                <img
                    src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=900"
                    alt="Students studying and working together around a laptop"
                    loading="lazy"
                >
                <figcaption>
                    Students learning and sharing ideas together.
                </figcaption>
            </figure>

            <figure>
                <img
                    src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=900"
                    alt="Books and study materials arranged on a desk"
                    loading="lazy"
                >
                <figcaption>
                    Reading and practising help build knowledge.
                </figcaption>
            </figure>

            <figure>
                <img
                    src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=900"
                    alt="Student using a laptop for digital learning"
                    loading="lazy"
                >
                <figcaption>
                    Digital tools make learning accessible.
                </figcaption>
            </figure>

            <h3>Learning Video</h3>

            <p>
                Enjoy this short animated video sample.
            </p>

            <video controls width="100%" preload="metadata">
                <source
                    src="https://www.w3schools.com/html/mov_bbb.mp4"
                    type="video/mp4"
                >
                Your browser does not support HTML video.
            </video>

            <h3>Audio Learning Sample</h3>

            <p>
                Listen to this short audio sample.
            </p>

            <audio controls preload="none">
                <source
                    src="https://www.w3schools.com/html/horse.mp3"
                    type="audio/mpeg"
                >
                Your browser does not support HTML audio.
            </audio>

        </section>

        <section id="resources">
            <h2>Learning Resources</h2>

            <ul>
                <li>
                    <a href="https://www.w3schools.com/html/" target="_blank">
                        HTML Tutorials
                    </a>
                </li>

                <li>
                    <a href="https://www.w3schools.com/css/" target="_blank">
                        CSS Tutorials
                    </a>
                </li>

                <li>
                    <a href="https://developer.mozilla.org/" target="_blank">
                        MDN Web Documentation
                    </a>
                </li>

                <li>
                    <a href="https://www.freecodecamp.org/" target="_blank">
                        Coding Practice
                    </a>
                </li>
            </ul>
        </section>

        <aside id="about">
            <h2>About LearnMore</h2>
            <p>
                Our goal is to make learning simple,
                accessible and enjoyable for students.
            </p>
        </aside>

    </main>

    <footer>
        <p>Just Fun and Workshop</p>
    </footer>

</body>
</html>
