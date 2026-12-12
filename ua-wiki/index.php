<?php
    // index.php
    // Front page: hero, heroes of U.A., courses and the application form
    require 'includes/helpers.php';
    require 'includes/data.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>U.A. High School | Plus Ultra</title>

        <!-- Google Fonts: Anton (big titles) and Barlow Semi Condensed (text) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Anton&family=Barlow+Semi+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- my own styles -->
        <link href="css/style.css" rel="stylesheet">
    </head>

    <body class="d-flex flex-column min-vh-100">

        <nav class="navbar navbar-expand-lg ua-nav sticky-top">
            <div class="container">

                <a class="navbar-brand ua-logo" href="index.php"><span class="ua-mark">U<i>A</i></span> High School</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                        <li class="nav-item"><a class="nav-link" href="index.php#heroes">Heroes</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php#program">Courses</a></li>

                        <?php if (isset($_SESSION['user'])) { ?>

                            <!-- logged in -->
                            <li class="nav-item"><a class="nav-link" href="home.php">The Wiki</a></li>
                            <li class="nav-item"><a class="btn btn-ua ms-lg-2" href="logout.php">Logout</a></li>
                        <?php } else { ?>

                            <!-- not logged in -->
                            <li class="nav-item"><a class="nav-link" href="login.php">Log in</a></li>
                            <li class="nav-item"><a class="btn btn-ua ms-lg-2" href="index.php#apply">Enroll now</a></li>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- moving news bar. The list is printed twice so the scroll can loop -->
        <div class="ticker" aria-label="Campus news">
            <div class="ticker-track">
                <?php foreach ($news as $newsItem) { ?>
                    <span><?php echo clean($newsItem); ?></span>
                <?php } ?>
                <?php foreach ($news as $newsItem) { ?>
                    <span><?php echo clean($newsItem); ?></span>
                <?php } ?>
            </div>
        </div>

        <main class="flex-grow-1">

            <!-- Introduction Section -->
            <section class="hero">
                <div class="hero-halftone" aria-hidden="true"></div>
                <div class="container position-relative">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-7">
                            <h1 class="hero-title"><span>Plus</span><span>Ultra<b>!</b></span></h1>
                            <p class="hero-lead">The nation's top hero school. Train your quirk, earn your license, and go beyond your limits.</p>
                            <div class="d-flex flex-wrap gap-3">
                                <a href="#apply" class="btn btn-ua btn-lg">Apply to U.A.</a>
                                <a href="#heroes" class="btn btn-ua-ghost btn-lg">Meet the heroes</a>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="panel-stack" aria-hidden="true">
                                <div class="panel p1"><em>U.S.J.</em></div>
                                <div class="panel p2"><em>MAIN GATE</em></div>
                                <div class="panel p3"><em>STADIUM</em></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


            <!-- MEET THE HEROES OF U.A. (the teachers) section -->
            <section id="heroes" class="py-6">
                <div class="container">
                    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
                        <h2 class="section-title">Meet the heroes of U.A.</h2>
                        <a href="faculty.php" class="btn btn-ua-ghost">See the faculty page</a>
                    </div>
                    <p class="mb-4">These pro heroes will be your teachers. Click a hero to read their profile (you need to log in or apply first).</p>

                    <div class="row g-4 card-grid">
                        <?php
                            // one card for every teacher in data.php
                            foreach ($faculty as $id => $teacher) {
                                displayPersonCard('teacher.php', $id, $teacher, $teacher['hero_name'], $teacher['name'] . ' · ' . $teacher['role']);
                            }
                        ?>
                    </div>
                </div>
            </section>


            <!-- CHOOSE YOUR COURSE section -->
            <section id="program" class="py-6 program">
                <div class="container">
                    <h2 class="section-title text-white mb-4">Choose your course</h2>

                    <div class="row g-0">
                        <div class="col-md-3 course c-hero">
                            <h3>Hero Course</h3>
                            <p>Combat drills, rescue training, and field work with pro heroes.</p>
                        </div>
                        <div class="col-md-3 course c-general">
                            <h3>General Education</h3>
                            <p>Core academics with room to transfer once your quirk develops.</p>
                        </div>
                        <div class="col-md-3 course c-support">
                            <h3>Support Course</h3>
                            <p>Design gear, gadgets, and costumes that heroes rely on.</p>
                        </div>
                        <div class="col-md-3 course c-manage">
                            <h3>Management Course</h3>
                            <p>Learn how to run the business side of the hero world.</p>
                        </div>
                    </div>
                </div>
            </section>


            <!-- APPLY TO U.A. (the application form) section -->
            <section id="apply" class="py-6">
                <div class="container">
                    <div class="row g-5">
                        <div class="col-lg-5">
                            <h2 class="section-title">Apply to U.A.</h2>
                            <p class="lead-sm">Fill in the form and send it. Once you are accepted you get a student pass to the U.A. wiki, with every student, teacher, class and facility.</p>
                            <p class="mt-4">Already a student? <a href="login.php">Log in here</a>.</p>
                            
                            <!-- students running towards the form (hidden on phones) -->
                             <img src="images/ua-students-running.png" class="apply-art d-none d-lg-block" alt="U.A. students running">
                        </div>

                        <div class="col-lg-7">
                            <form action="register.php" method="POST" class="ua-form">

                                <!-- PERSONAL INFORMATION -->
                                <h3 class="form-heading">Personal Information</h3>

                                <div class="mb-3">
                                    <label for="fullname" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Enter your name" required>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="example@gmail.com" required>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" minlength="8" maxlength="20" required>
                                    <div class="form-text">8 to 20 characters.</div>
                                </div>

                                <div class="row g-3 mb-4">
                                    <div class="col-sm-6">
                                        <label for="age" class="form-label">Age</label>
                                        <input type="number" class="form-control" id="age" name="age" min="13" max="100" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="birthdate" class="form-label">Birthday</label>
                                        <input type="date" class="form-control" id="birthdate" name="birthdate" required>
                                    </div>
                                </div>

                                <!-- HERO INFORMATION -->
                                <h3 class="form-heading">Hero Information</h3>

                                <div class="mb-3">
                                    <label for="quirk" class="form-label">Your Quirk</label>
                                    <input type="text" class="form-control" id="quirk" name="quirk" placeholder="e.g. Zero Gravity" required>
                                </div>

                                <div class="mb-3">
                                    <p class="form-label mb-2">Quirk Type</p>

                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="emitter" name="quirktype" value="Emitter" required>
                                        <label class="form-check-label" for="emitter">Emitter</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="transformation" name="quirktype" value="Transformation" required>
                                        <label class="form-check-label" for="transformation">Transformation</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="mutant" name="quirktype" value="Mutant" required>
                                        <label class="form-check-label" for="mutant">Mutant</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="course" class="form-label">Course</label>
                                    <select class="form-select" id="course" name="course">
                                        <option value="Hero Course">Hero Course</option>
                                        <option value="General Education">General Education</option>
                                        <option value="Support Course">Support Course</option>
                                        <option value="Management Course">Management Course</option>
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label for="reason" class="form-label">Why do you want to join U.A.?</label>
                                    <textarea class="form-control" id="reason" name="reason" rows="4" placeholder="Tell us your dream..." required></textarea>
                                </div>

                                <button type="submit" class="btn btn-ua btn-lg">Submit application</button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

        </main>

        <footer class="ua-footer">
            <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
                <strong class="ua-logo"><span class="ua-mark">U<i>A</i></span> Go beyond. Plus Ultra.</strong>
                <small>
                    School project for WST1. My Hero Academia ©; Kohei Horikoshi.
                    Images and info credit: <a href="https://myheroacademia.fandom.com/" target="_blank">MHA Fandom Wiki</a>
                </small>
            </div>
        </footer>

        <!-- Bootstrap JS (needed for the mobile navbar button) -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
