<?php
    // classes.php
    // list of all classes
    require 'includes/helpers.php';
    requireLogin();
    require 'includes/data.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Classes | U.A. Wiki</title>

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
                <a class="navbar-brand ua-logo" href="home.php"><span class="ua-mark">U<i>A</i></span> High School</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                        <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="students.php">Students</a></li>
                        <li class="nav-item"><a class="nav-link" href="faculty.php">Faculty</a></li>
                        <li class="nav-item"><a class="nav-link" href="facilities.php">Facilities</a></li>
                        <li class="nav-item"><a class="nav-link active" href="classes.php">Classes</a></li>
                        <li class="nav-item"><span class="navbar-text text-warning">Hi, <?php echo clean($_SESSION['user']); ?></span></li>
                        <li class="nav-item"><a class="btn btn-ua btn-sm ms-lg-2" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="flex-grow-1">

            <section class="page-band">
                <div class="hero-halftone" aria-hidden="true"></div>
                <div class="container position-relative">
                    <h1 class="page-title">Classes</h1>
                    <p class="page-sub">Pick a class to see its homeroom teacher and students.</p>
                </div>
            </section>

            <div class="container page-body">
                <div class="row g-4">
                    <?php foreach ($classes as $classKey => $classInfo) { ?>
                        <?php
                            // text under the class name
                            $homeroomText = 'No homeroom teacher listed';
                            if (isset($faculty[$classInfo['homeroom']])) {
                                $homeroomText = 'Homeroom: ' . $faculty[$classInfo['homeroom']]['hero_name'];
                            }
                        ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="class.php?id=<?php echo urlencode($classKey); ?>" class="menu-tile <?php echo getCourseColor($classInfo['course']); ?>">
                                <span class="tile-number"><?php echo clean($classInfo['course']); ?></span>
                                <span class="tile-title d-block"><?php echo clean($classInfo['name']); ?></span>
                                <span class="tile-text"><?php echo clean($homeroomText); ?></span>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>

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
