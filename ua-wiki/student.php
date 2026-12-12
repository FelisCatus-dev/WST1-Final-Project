<?php
    // profile page for one student
    // student.php?id=midoriya

    require 'includes/helpers.php';
    requireLogin();
    require 'includes/data.php';

    $id = '';
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
    }

    // id not found? go back to the list
    if (!isset($students[$id])) {
        header('Location: students.php');
        exit;
    }

    $student = $students[$id];

    // find the student's class (null if it doesn't exist)
    $classInfo = null;
    if (isset($classes[$student['class']])) {
        $classInfo = $classes[$student['class']];
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo clean($student['name']); ?> | U.A. Wiki</title>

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
                        <li class="nav-item"><a class="nav-link active" href="students.php">Students</a></li>
                        <li class="nav-item"><a class="nav-link" href="faculty.php">Faculty</a></li>
                        <li class="nav-item"><a class="nav-link" href="facilities.php">Facilities</a></li>
                        <li class="nav-item"><a class="nav-link" href="classes.php">Classes</a></li>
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
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="students.php">Students</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo clean($student['name']); ?></li>
                        </ol>
                    </nav>
                    <h1 class="page-title"><?php echo clean($student['name']); ?></h1>
                    <p class="page-sub">Class <?php echo clean($student['class']); ?></p>
                </div>
            </section>

            <div class="container page-body">
                <div class="row g-5">

                    <div class="col-lg-5">
                        <div class="profile-photo-box c-red">
                            <img src="<?php echo clean(getPhoto($student['photo'])); ?>" alt="<?php echo clean($student['name']); ?>">
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="profile-panel">

                            <div class="quirk-box c-red">
                                Quirk<br>
                                <strong><?php echo clean($student['quirk']); ?></strong>
                                <div><?php echo clean($student['quirk_desc']); ?></div>
                            </div>

                            <p><?php echo clean($student['bio']); ?></p>

                            <dl class="info-list">
                                <dt>Hero name</dt>
                                <dd><?php echo clean($student['hero_name']); ?></dd>

                                <dt>Birthday</dt>
                                <dd><?php echo clean($student['birthday']); ?></dd>

                                <dt>Height</dt>
                                <dd><?php echo clean($student['height']); ?></dd>

                                <dt>Class</dt>
                                <dd>
                                    <?php if ($classInfo) { ?>
                                        <a href="class.php?id=<?php echo urlencode($student['class']); ?>"><?php echo clean($classInfo['name']); ?></a>
                                    <?php } else { ?>
                                        <?php echo clean($student['class']); ?>
                                    <?php } ?>
                                </dd>
                            </dl>

                            <a href="students.php" class="btn btn-ua-ghost">← Back to students</a>
                        </div>
                    </div>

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
