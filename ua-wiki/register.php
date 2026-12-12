<?php
    // register.php - handles the application form
    // The account only lives in the session
    require 'includes/helpers.php';

    // only accept form submissions
    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        header('Location: index.php#apply');
        exit;
    }

    $name      = $_POST['fullname']  ?? '';
    $email     = $_POST['email']     ?? '';
    $age       = $_POST['age']       ?? '';
    $birthdate = $_POST['birthdate'] ?? '';
    $quirk     = $_POST['quirk']     ?? '';
    $quirktype = $_POST['quirktype'] ?? '';
    $course    = $_POST['course']    ?? '';
    $reason    = $_POST['reason']    ?? '';

    // check the input again on the server
    $errorMessage = '';
    if (trim($name) == '' || strpos($email, '@') === false) {
        $errorMessage = 'Invalid input. Please go back and fill in the form correctly.';
    } else {
        // log the applicant in
        $_SESSION['user'] = trim($name);
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Application | U.A. High School</title>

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

        <main class="flex-grow-1">

            <section class="login-section">
                <div class="hero-halftone" aria-hidden="true"></div>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-12 col-md-10 col-lg-6">

                            <div class="ua-form">

                                <?php if ($errorMessage != '') { ?>

                                    <h1 class="login-title">Oops!</h1>
                                    <div class="alert alert-danger ua-alert"><?php echo clean($errorMessage); ?></div>
                                    <a href="index.php#apply" class="btn btn-ua btn-lg">Back to the form</a>

                                <?php } else { ?>

                                    <div class="stamp">Accepted!</div>
                                    <h1 class="login-title">Welcome to U.A., <?php echo clean(trim($name)); ?>!</h1>

                                    <ul class="list-group list-group-flush mb-4">
                                        <li class="list-group-item"><strong>Email:</strong> <?php echo clean($email); ?></li>
                                        <li class="list-group-item"><strong>Age:</strong> <?php echo clean($age); ?></li>
                                        <li class="list-group-item"><strong>Birthday:</strong> <?php echo clean($birthdate); ?></li>
                                        <li class="list-group-item"><strong>Quirk:</strong> <?php echo clean($quirk); ?> (<?php echo clean($quirktype); ?>)</li>
                                        <li class="list-group-item"><strong>Course:</strong> <?php echo clean($course); ?></li>
                                        <li class="list-group-item"><strong>Reason:</strong> <?php echo nl2br(clean($reason)); ?></li>
                                    </ul>

                                    <a href="home.php" class="btn btn-ua btn-lg">Enter the school</a>

                                <?php } ?>

                            </div>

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
