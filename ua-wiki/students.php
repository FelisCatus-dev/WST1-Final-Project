<?php
    // students.php
    // List of all students, a search box and class filter buttons
    require 'includes/helpers.php';
    requireLogin();
    require 'includes/data.php';

    // search: ?search=bakugo (looks in name, hero name and quirk)
    $searchText = '';
    if (isset($_GET['search'])) {
        $searchText = trim($_GET['search']);
    }

    // class filter: ?class=1-A (empty means all classes)
    $classFilter = '';
    if (isset($_GET['class'])) {
        $classFilter = $_GET['class'];
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Students | U.A. Wiki</title>

        <!-- Google Fonts: Anton (big titles) and Barlow Semi Condensed (text) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Anton&family=Barlow+Semi+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- CSS -->
        <link href="css/style.css" rel="stylesheet">
    </head>

    <body class="d-flex flex-column min-vh-100">
        
        <!-- navigation bar duh -->
        <nav class="navbar navbar-expand-lg ua-nav sticky-top">
            <div class="container">
                <a class="navbar-brand ua-logo" href="home.php"><span class="ua-mark">U<i>A</i></span> High School</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

                        <!-- navigation bar options and where they send you -->
                        <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link active" href="students.php">Students</a></li>
                        <li class="nav-item"><a class="nav-link" href="faculty.php">Faculty</a></li>
                        <li class="nav-item"><a class="nav-link" href="facilities.php">Facilities</a></li>
                        <li class="nav-item"><a class="nav-link" href="classes.php">Classes</a></li>

                        <!-- Gets the user to say Hi, [username] -->
                        <li class="nav-item"><span class="navbar-text text-warning">Hi, <?php echo clean($_SESSION['user']); ?></span></li>
                        
                        <!-- exit -->
                        <li class="nav-item"><a class="btn btn-ua btn-sm ms-lg-2" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="flex-grow-1">

            <section class="page-band">
                <div class="hero-halftone" aria-hidden="true"></div>
                <div class="container position-relative">
                    <h1 class="page-title">Students</h1>
                    <p class="page-sub">Search for a student or pick a class.</p>
                </div>
            </section>

            <div class="container page-body">

                <!-- search box (keeps the chosen class) -->
                <form class="row g-2 mb-3" action="students.php" method="GET">
                    <input type="hidden" name="class" value="<?php echo clean($classFilter); ?>">

                    <div class="col-12 col-md-8 col-lg-6">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by name, hero name or quirk"
                            value="<?php echo clean($searchText); ?>"
                        >
                    </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-ua">Search</button>
                        <a href="students.php" class="btn btn-ua-ghost">Clear</a>
                    </div>
                </form>

                <!-- class filter buttons -->
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="students.php" class="btn btn-filter <?php if ($classFilter == '') { echo 'active'; } ?>">All</a>

                    <?php foreach ($classes as $classKey => $classInfo) { ?>
                        <a href="students.php?class=<?php echo urlencode($classKey); ?>"
                           class="btn btn-filter <?php if ($classFilter == $classKey) { echo 'active'; } ?>">
                            <?php echo clean($classKey); ?>
                        </a>
                    <?php } ?>
                </div>

                <div class="row g-4 card-grid">
                    <?php
                        $matchCount = 0;

                        // $id is the key ('midoriya'), $student is that student's info
                        foreach ($students as $id => $student) {

                            // skip students that are not in the chosen class
                            if ($classFilter != '' && $student['class'] != $classFilter) {
                                continue; // jump to the next student
                            }

                            // skip students that don't match the search
                            if ($searchText != '') {
                                $searchableText = $student['name'] . ' ' . $student['hero_name'] . ' ' . $student['quirk'];
                                if (stripos($searchableText, $searchText) === false) {
                                    continue; // no match: jump to the next student
                                }
                            }

                            // function displayPersonCard($page, $id, $person, $title, $line)
                            displayPersonCard('student.php', $id, $student, $student['name'], $student['hero_name'] . ' · Class ' . $student['class']);
                            $matchCount++;
                        }
                    ?>
                </div>

                <?php if ($matchCount == 0) { ?>
                    <div class="alert alert-warning ua-alert mt-3">No students found.</div>
                <?php } ?>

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
