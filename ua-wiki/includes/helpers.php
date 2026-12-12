<?php
    // helpers.php - helper functions

    // start the session so we can remember who is logged in
    session_start();

    // converts special characters to html-safe texts
    function clean($value) {
        return htmlspecialchars($value, ENT_QUOTES); // ENT_QUOTES just means include the "" and ''
    }

    // if nobody is logged in, send them to the login page
    function requireLogin() {
        if (!isset($_SESSION['user'])) {
            header('Location: login.php?msg=login');
            exit; // like return
        }
    }

    // return the photo path, or the placeholder if the file does not exist
    function getPhoto($path) {
        if ($path != '' && file_exists($path)) {
            return $path;
        }
        return 'images/placeholder.svg';
    }

    // show one card for a student or a teacher
    // $page   = page the card links to ('student.php' or 'teacher.php')
    // $id     = the key in data.php (example: 'midoriya')
    // $person = the info of that person from data.php
    // $title  = the big text on the card
    // $line   = the small text under the title
    // The color of the card is set in style.css (.card-grid)
    function displayPersonCard($page, $id, $person, $title, $line) {
        echo '<div class="col-6 col-md-4 col-xl-3">';
        echo '    <a href="' . $page . '?id=' . urlencode($id) . '" class="person-card">';
        echo '        <div class="person-photo">';
        echo '            <img src="' . clean(getPhoto($person['photo'])) . '" alt="' . clean($person['name']) . '">';
        echo '        </div>';

        echo '        <div class="person-info">';
        echo '            <h3>' . clean($title) . '</h3>';
        echo '            <p>' . clean($line) . '</p>';
        echo '            <p class="person-quirk">Quirk: <strong>' . clean($person['quirk']) . '</strong></p>';
        echo '        </div>';
        echo '    </a>';
        echo '</div>';
    }

    // return the color class for a course (the colors are in style.css)
    function getCourseColor($course) {
        if ($course == 'Hero Course') {
            return 'c-red';
        }
        if ($course == 'General Education') {
            return 'c-navy';
        }
        if ($course == 'Support Course') {
            return 'c-gold';
        }
        return 'c-green'; // Management or Business Course
    }
?>
