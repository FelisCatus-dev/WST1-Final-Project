<?php
    // login.php
    // Login page for students
    require 'includes/helpers.php';

    // already logged in? go to the home page
    if (isset($_SESSION['user'])) {
        header('Location: home.php');
        exit;
    }

    // fixed account
    $validUsername = 'user';
    $validPassword = 'user12345678';

    $error = '';
    $notice = '';

    // sent here by requireLogin() because the visitor tried to open a wiki page
    if (isset($_GET['msg']) && $_GET['msg'] == 'login') {
        $notice = 'Please log in (or apply to U.A.) to see that page.';
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        if ($username == $validUsername && $password == $validPassword) {
            $_SESSION['user'] = 'User';
            header('Location: home.php');
            exit;
        }
        $error = 'Wrong username or password. Try again!';
    }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Log in | U.A. High School</title>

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
                        <li class="nav-item"><a class="nav-link" href="index.php#apply">Apply</a></li>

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
                        <div class="col-12 col-md-8 col-lg-5">

                            <div class="ua-form">
                                <h1 class="login-title">Student login</h1>

                                <?php if ($notice != '') { ?>
                                    <div class="alert alert-info ua-alert"><?php echo clean($notice); ?></div>
                                <?php } ?>

                                <?php if ($error != '') { ?>
                                    <div class="alert alert-danger ua-alert"><?php echo clean($error); ?></div>
                                <?php } ?>

                                <form action="login.php" method="POST">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" class="form-control" id="username" name="username" required>
                                    </div>

                                    <div class="mb-4">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-ua btn-lg">Enter U.A.</button>
                                    </div>
                                </form>

                                <hr>
                                <p class="text-center mb-1">New here?</p>
                                <div class="d-grid">
                                    <a href="index.php#apply" class="btn btn-ua-ghost">Apply to U.A.</a>
                                </div>

                                <!-- demo login -->
                                <p class="text-center text-muted small mt-3 mb-0">Demo login: user / user12345678</p>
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
