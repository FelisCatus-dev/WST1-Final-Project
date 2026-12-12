<?php
    // data.php - all the information of the wiki

    // STUDENTS
    $students = [

        // This is the $id
        'midoriya' => [ // This is the $student
            'name'       => 'Izuku Midoriya',
            'hero_name'  => 'Deku',
            'quirk'      => 'One For All',
            'quirk_desc' => 'A power stockpiling quirk passed down from user to user.',
            'class'      => '1-A',
            'birthday'   => 'July 15',
            'height'     => '166 cm',
            'bio'        => 'A quirkless boy who inherited One For All from All Might and enrolled in U.A. High School\'s Hero Course.',
            'photo'      => 'images/students/midoriya.jpg',
        ],

        'bakugo' => [
            'name'       => 'Katsuki Bakugo',
            'hero_name'  => 'Dynamight',
            'quirk'      => 'Explosion',
            'quirk_desc' => 'Sweats nitroglycerin-like sweat from his palms and ignites it to cause explosions.',
            'class'      => '1-A',
            'birthday'   => 'April 20',
            'height'     => '172 cm',
            'bio'        => 'Midoriya\'s childhood rival. Ambitious, fierce, and determined to become the number one hero.',
            'photo'      => 'images/students/bakugo.jpg',
        ],

        'uraraka' => [
            'name'       => 'Ochaco Uraraka',
            'hero_name'  => 'Uravity',
            'quirk'      => 'Zero Gravity',
            'quirk_desc' => 'Makes anything she touches with her fingertips weightless.',
            'class'      => '1-A',
            'birthday'   => 'December 27',
            'height'     => '156 cm',
            'bio'        => 'A cheerful classmate who wants to become a hero to support her family.',
            'photo'      => 'images/students/uraraka.jpg',
        ],

        'todoroki' => [
            'name'       => 'Shoto Todoroki',
            'hero_name'  => 'Shoto',
            'quirk'      => 'Half-Cold Half-Hot',
            'quirk_desc' => 'Freezes with his right side and produces flames from his left.',
            'class'      => '1-A',
            'birthday'   => 'January 11',
            'height'     => '176 cm',
            'bio'        => 'A recommended-entry student and the son of the pro hero Endeavor.',
            'photo'      => 'images/students/todoroki.jpg',
        ],

        'ida' => [
            'name'       => 'Tenya Ida',
            'hero_name'  => 'Ingenium',
            'quirk'      => 'Engine',
            'quirk_desc' => 'Engines in his calves give him a big boost in running speed.',
            'class'      => '1-A',
            'birthday'   => 'August 22',
            'height'     => '179 cm',
            'bio'        => 'The serious and hard-working Class Representative of 1-A, who comes from a family of heroes.',
            'photo'      => 'images/students/ida.jpg',
        ],

        'yaoyorozu' => [
            'name'       => 'Momo Yaoyorozu',
            'hero_name'  => 'Creati',
            'quirk'      => 'Creation',
            'quirk_desc' => 'Creates any non-living object from the fats in her body, as long as she knows how it is made.',
            'class'      => '1-A',
            'birthday'   => 'September 23',
            'height'     => '173 cm',
            'bio'        => 'The smart Vice Representative of 1-A and a recommended-entry student.',
            'photo'      => 'images/students/yaoyorozu.jpg',
        ],

        'kirishima' => [
            'name'       => 'Eijiro Kirishima',
            'hero_name'  => 'Red Riot',
            'quirk'      => 'Hardening',
            'quirk_desc' => 'Hardens his body to become a tough shield and a strong fighter.',
            'class'      => '1-A',
            'birthday'   => 'October 16',
            'height'     => '170 cm',
            'bio'        => 'A cheerful, loyal and manly student who is always ready to help his friends.',
            'photo'      => 'images/students/kirishima.jpg',
        ],

        'kaminari' => [
            'name'       => 'Denki Kaminari',
            'hero_name'  => 'Chargebolt',
            'quirk'      => 'Electrification',
            'quirk_desc' => 'Discharges electricity, but using too much makes him unable to think straight for a while.',
            'class'      => '1-A',
            'birthday'   => 'June 29',
            'height'     => '168 cm',
            'bio'        => 'A friendly and easygoing student who loves joking around with his classmates.',
            'photo'      => 'images/students/kaminari.jpg',
        ],

        'jiro' => [
            'name'       => 'Kyoka Jiro',
            'hero_name'  => 'Earphone Jack',
            'quirk'      => 'Earphone Jack',
            'quirk_desc' => 'Her earlobes are long jacks that can plug into things to hear sounds from far away, or to blast her heartbeat as sound waves.',
            'class'      => '1-A',
            'birthday'   => 'August 1',
            'height'     => '154 cm',
            'bio'        => 'A calm and sarcastic student who loves music and plays several instruments.',
            'photo'      => 'images/students/jiro.jpg',
        ],

        'ashido' => [
            'name'       => 'Mina Ashido',
            'hero_name'  => 'Pinky',
            'quirk'      => 'Acid',
            'quirk_desc' => 'Secretes acid from her skin and can control how strong it is.',
            'class'      => '1-A',
            'birthday'   => 'July 30',
            'height'     => '159 cm',
            'bio'        => 'An upbeat and sociable student who loves to dance.',
            'photo'      => 'images/students/ashido.jpg',
        ],

        'asui' => [
            'name'       => 'Tsuyu Asui',
            'hero_name'  => 'Froppy',
            'quirk'      => 'Frog',
            'quirk_desc' => 'Gives her the abilities of a frog, like a long tongue, strong jumps and sticking to walls.',
            'class'      => '1-A',
            'birthday'   => 'February 12',
            'height'     => '150 cm',
            'bio'        => 'A calm and honest student who says exactly what she thinks. Friends call her Tsu.',
            'photo'      => 'images/students/asui.jpg',
        ],

        'tokoyami' => [
            'name'       => 'Fumikage Tokoyami',
            'hero_name'  => 'Tsukuyomi',
            'quirk'      => 'Dark Shadow',
            'quirk_desc' => 'A living shadow named Dark Shadow that attacks and defends, but gets harder to control in the dark.',
            'class'      => '1-A',
            'birthday'   => 'October 30',
            'height'     => '158 cm',
            'bio'        => 'A calm and serious student with a bird head. He likes dark and cool things.',
            'photo'      => 'images/students/tokoyami.jpg',
        ],

        'shoji' => [
            'name'       => 'Mezo Shoji',
            'hero_name'  => 'Tentacole',
            'quirk'      => 'Dupli-Arms',
            'quirk_desc' => 'Grows extra limbs on his arms that can copy body parts such as eyes, ears and mouths.',
            'class'      => '1-A',
            'birthday'   => 'February 15',
            'height'     => '187 cm',
            'bio'        => 'A quiet and dependable student who is great at scouting and rescue.',
            'photo'      => 'images/students/shoji.jpg',
        ],

        'koda' => [
            'name'       => 'Koji Koda',
            'hero_name'  => 'Anima',
            'quirk'      => 'Anivoice',
            'quirk_desc' => 'Can talk to animals and ask for their help.',
            'class'      => '1-A',
            'birthday'   => 'February 1',
            'height'     => '186 cm',
            'bio'        => 'A shy and gentle student who loves animals.',
            'photo'      => 'images/students/koda.jpg',
        ],

        'sato' => [
            'name'       => 'Rikido Sato',
            'hero_name'  => 'Sugarman',
            'quirk'      => 'Sugar Rush',
            'quirk_desc' => 'Eats sugar to boost his strength for a short time.',
            'class'      => '1-A',
            'birthday'   => 'June 19',
            'height'     => '185 cm',
            'bio'        => 'A kind student who loves baking sweets for his friends.',
            'photo'      => 'images/students/sato.jpg',
        ],

        'sero' => [
            'name'       => 'Hanta Sero',
            'hero_name'  => 'Cellophane',
            'quirk'      => 'Tape',
            'quirk_desc' => 'Shoots tape from his elbows to grab, tie up or swing around.',
            'class'      => '1-A',
            'birthday'   => 'July 28',
            'height'     => '177 cm',
            'bio'        => 'A friendly and easygoing student who gets along with everyone.',
            'photo'      => 'images/students/sero.jpg',
        ],

        'ojiro' => [
            'name'       => 'Mashirao Ojiro',
            'hero_name'  => 'Tailman',
            'quirk'      => 'Tail',
            'quirk_desc' => 'A strong tail that he uses for balance, defense and attacks.',
            'class'      => '1-A',
            'birthday'   => 'May 28',
            'height'     => '169 cm',
            'bio'        => 'A calm and reliable student who is also skilled in martial arts.',
            'photo'      => 'images/students/ojiro.jpg',
        ],

        'aoyama' => [
            'name'       => 'Yuga Aoyama',
            'hero_name'  => 'Can\'t Stop Twinkling',
            'quirk'      => 'Navel Laser',
            'quirk_desc' => 'Fires a laser from his navel, but too much makes his stomach hurt.',
            'class'      => '1-A',
            'birthday'   => 'May 30',
            'height'     => '168 cm',
            'bio'        => 'A dramatic and sparkly student who loves attention.',
            'photo'      => 'images/students/aoyama.jpg',
        ],

        'hagakure' => [
            'name'       => 'Toru Hagakure',
            'hero_name'  => 'Invisible Girl',
            'quirk'      => 'Invisibility',
            'quirk_desc' => 'Her whole body is invisible, which makes her perfect for sneaking around.',
            'class'      => '1-A',
            'birthday'   => 'June 16',
            'height'     => '152 cm',
            'bio'        => 'A cheerful and energetic student. Her expressions are hard to see, but her mood is easy to feel.',
            'photo'      => 'images/students/hagakure.jpg',
        ],

        'mineta' => [
            'name'       => 'Minoru Mineta',
            'hero_name'  => 'Grape Juice',
            'quirk'      => 'Pop Off',
            'quirk_desc' => 'Pulls sticky balls off his head that stick to anything and can trap enemies.',
            'class'      => '1-A',
            'birthday'   => 'October 8',
            'height'     => '108 cm',
            'bio'        => 'The shortest student in 1-A. He is cowardly and often causes trouble, but his sticky balls are useful in a fight.',
            'photo'      => 'images/students/mineta.jpg',
        ],

        'kendo' => [
            'name'       => 'Itsuka Kendo',
            'hero_name'  => 'Battle Fist',
            'quirk'      => 'Big Fist',
            'quirk_desc' => 'Makes her hands bigger so she can punch hard and block attacks.',
            'class'      => '1-B',
            'birthday'   => 'September 9',
            'height'     => '166 cm',
            'bio'        => 'The kind and sensible leader of Class 1-B.',
            'photo'      => 'images/students/kendo.jpg',
        ],

        'monoma' => [
            'name'       => 'Neito Monoma',
            'hero_name'  => 'Phantom Thief',
            'quirk'      => 'Copy',
            'quirk_desc' => 'Copies the quirk of anyone he touches and can use it for about five minutes.',
            'class'      => '1-B',
            'birthday'   => 'May 13',
            'height'     => '170 cm',
            'bio'        => 'A boastful student who is very jealous of Class 1-A.',
            'photo'      => 'images/students/monoma.jpg',
        ],

        'shiozaki' => [
            'name'       => 'Ibara Shiozaki',
            'hero_name'  => 'Vine',
            'quirk'      => 'Vines',
            'quirk_desc' => 'Her hair is made of vines that she can grow, stretch and control.',
            'class'      => '1-B',
            'birthday'   => 'September 8',
            'height'     => '167 cm',
            'bio'        => 'A polite and religious student who often prays.',
            'photo'      => 'images/students/shiozaki.jpg',
        ],

        'tetsutetsu' => [
            'name'       => 'Tetsutetsu Tetsutetsu',
            'hero_name'  => 'Real Steel',
            'quirk'      => 'Steel',
            'quirk_desc' => 'Turns his body into steel to become very tough and strong.',
            'class'      => '1-B',
            'birthday'   => 'October 16',
            'height'     => '174 cm',
            'bio'        => 'A hot-blooded and friendly student who likes a good fight.',
            'photo'      => 'images/students/tetsutetsu.jpg',
        ],

        'kaibara' => [
            'name'       => 'Sen Kaibara',
            'hero_name'  => 'Spiral',
            'quirk'      => 'Gyrate',
            'quirk_desc' => 'Spins his body very fast like a drill to attack.',
            'class'      => '1-B',
            'birthday'   => 'June 12',
            'height'     => '172 cm',
            'bio'        => 'A calm member of Class 1-B.',
            'photo'      => 'images/students/kaibara.jpg',
        ],

        'kamakiri' => [
            'name'       => 'Togaru Kamakiri',
            'hero_name'  => 'Jack Mantis',
            'quirk'      => 'Razor Sharp',
            'quirk_desc' => 'Grows sharp blades along his arms.',
            'class'      => '1-B',
            'birthday'   => 'January 7',
            'height'     => '189 cm',
            'bio'        => 'A tall and quiet student with blade-like arms.',
            'photo'      => 'images/students/kamakiri.jpg',
        ],

        'kuroiro' => [
            'name'       => 'Shihai Kuroiro',
            'hero_name'  => 'Vantablack',
            'quirk'      => 'Black',
            'quirk_desc' => 'Turns into a black shadow that can pass through gaps and attack.',
            'class'      => '1-B',
            'birthday'   => 'November 1',
            'height'     => '176 cm',
            'bio'        => 'A sneaky student who likes tricky plans.',
            'photo'      => 'images/students/kuroiro.jpg',
        ],

        'kodai' => [
            'name'       => 'Yui Kodai',
            'hero_name'  => 'Rule',
            'quirk'      => 'Size',
            'quirk_desc' => 'Can make objects bigger or smaller by touching them.',
            'class'      => '1-B',
            'birthday'   => 'December 19',
            'height'     => '160 cm',
            'bio'        => 'A calm and quiet student.',
            'photo'      => 'images/students/kodai.jpg',
        ],

        'komori' => [
            'name'       => 'Kinoko Komori',
            'hero_name'  => 'Shemage',
            'quirk'      => 'Mushroom',
            'quirk_desc' => 'Grows mushrooms from her body, especially when it is damp.',
            'class'      => '1-B',
            'birthday'   => 'December 2',
            'height'     => '152 cm',
            'bio'        => 'A shy student who loves mushrooms.',
            'photo'      => 'images/students/komori.jpg',
        ],

        'shishida' => [
            'name'       => 'Jurota Shishida',
            'hero_name'  => 'Gevaudan',
            'quirk'      => 'Beast',
            'quirk_desc' => 'Turns into a strong beast with sharp claws and fast speed.',
            'class'      => '1-B',
            'birthday'   => 'March 26',
            'height'     => '174 cm',
            'bio'        => 'A quiet student who becomes fierce in beast form.',
            'photo'      => 'images/students/shishida.jpg',
        ],

        'shoda' => [
            'name'       => 'Nirengeki Shoda',
            'hero_name'  => 'Mines',
            'quirk'      => 'Twin Impact',
            'quirk_desc' => 'Hits an object twice to send out a shockwave.',
            'class'      => '1-B',
            'birthday'   => 'February 2',
            'height'     => '165 cm',
            'bio'        => 'A friendly student who gets along with Class 1-A.',
            'photo'      => 'images/students/shoda.jpg',
        ],

        'tsunotori' => [
            'name'       => 'Pony Tsunotori',
            'hero_name'  => 'Rocketti',
            'quirk'      => 'Horn Cannon',
            'quirk_desc' => 'Shoots her horns like missiles and grows them back.',
            'class'      => '1-B',
            'birthday'   => 'April 21',
            'height'     => '155 cm',
            'bio'        => 'A cheerful exchange student from America.',
            'photo'      => 'images/students/tsunotori.jpg',
        ],

        'tsuburaba' => [
            'name'       => 'Kosei Tsuburaba',
            'hero_name'  => 'Tsuburaba',
            'quirk'      => 'Solid Air',
            'quirk_desc' => 'Hardens the air to make solid walls and platforms.',
            'class'      => '1-B',
            'birthday'   => 'May 19',
            'height'     => '170 cm',
            'bio'        => 'A student who uses air to protect his team.',
            'photo'      => 'images/students/tsuburaba.jpg',
        ],

        'tokage' => [
            'name'       => 'Setsuna Tokage',
            'hero_name'  => 'Lizardy',
            'quirk'      => 'Lizard Tail Splitter',
            'quirk_desc' => 'Splits her body into pieces that she can control separately.',
            'class'      => '1-B',
            'birthday'   => 'October 13',
            'height'     => '158 cm',
            'bio'        => 'A playful and relaxed student.',
            'photo'      => 'images/students/tokage.jpg',
        ],

        'fukidashi' => [
            'name'       => 'Manga Fukidashi',
            'hero_name'  => 'Comicman',
            'quirk'      => 'Comic',
            'quirk_desc' => 'Writes sound effects in the air that make those sounds really happen.',
            'class'      => '1-B',
            'birthday'   => 'February 2',
            'height'     => '140 cm',
            'bio'        => 'The shortest student in 1-B. He is a bit shy but creative.',
            'photo'      => 'images/students/fukidashi.jpg',
        ],

        'honenuki' => [
            'name'       => 'Juzo Honenuki',
            'hero_name'  => 'Mudman',
            'quirk'      => 'Softening',
            'quirk_desc' => 'Softens anything he touches, like turning the ground into mud.',
            'class'      => '1-B',
            'birthday'   => 'June 20',
            'height'     => '174 cm',
            'bio'        => 'A relaxed student who likes helping his team.',
            'photo'      => 'images/students/honenuki.jpg',
        ],

        'bondo' => [
            'name'       => 'Kojiro Bondo',
            'hero_name'  => 'Plamo',
            'quirk'      => 'Cemedine',
            'quirk_desc' => 'Makes a strong glue-like substance that hardens when it dries.',
            'class'      => '1-B',
            'birthday'   => 'December 23',
            'height'     => '191 cm',
            'bio'        => 'The tallest student in 1-B, and a gentle one.',
            'photo'      => 'images/students/bondo.jpg',
        ],

        'yanagi' => [
            'name'       => 'Reiko Yanagi',
            'hero_name'  => 'Emily',
            'quirk'      => 'Poltergeist',
            'quirk_desc' => 'Moves objects with her mind without touching them.',
            'class'      => '1-B',
            'birthday'   => 'February 11',
            'height'     => '165 cm',
            'bio'        => 'A quiet student who likes spooky things.',
            'photo'      => 'images/students/yanagi.jpg',
        ],

        'rin' => [
            'name'       => 'Hiryu Rin',
            'hero_name'  => 'Long Weizi',
            'quirk'      => 'Scales',
            'quirk_desc' => 'Her skin is covered in hard scales that protect her.',
            'class'      => '1-B',
            'birthday'   => 'July 14',
            'height'     => '170 cm',
            'bio'        => 'An exchange student from China.',
            'photo'      => 'images/students/rin.jpg',
        ],

        'awase' => [
            'name'       => 'Yosetsu Awase',
            'hero_name'  => 'Welder',
            'quirk'      => 'Weld',
            'quirk_desc' => 'Fuses metal objects together by touching them.',
            'class'      => '1-B',
            'birthday'   => 'November 7',
            'height'     => '172 cm',
            'bio'        => 'A calm student who is good at supporting his team.',
            'photo'      => 'images/students/awase.jpg',
        ],

        'shinso' => [
            'name'       => 'Hitoshi Shinso',
            'hero_name'  => 'NightHide',
            'quirk'      => 'Brainwashing',
            'quirk_desc' => 'Takes control of anyone who answers his voice.',
            'class'      => '1-C',
            'birthday'   => 'July 1',
            'height'     => '177 cm',
            'bio'        => 'A General Education student who dreams of becoming a hero and works hard to join the Hero Course.',
            'photo'      => 'images/students/shinso.jpg',
        ],

        'hatsume' => [
            'name'       => 'Mei Hatsume',
            'hero_name'  => 'None',
            'quirk'      => 'Zoom',
            'quirk_desc' => 'Can see far away and zoom in on things, which helps her build her gadgets.',
            'class'      => '1-H',
            'birthday'   => 'April 18',
            'height'     => '157cm',
            'bio'        => 'A Support Course student who loves making gadgets and calls them her babies.',
            'photo'      => 'images/students/hatsume.jpg',
        ],

        'fuwa' => [
            'name'       => 'Mawata Fuwa',
            'hero_name'  => 'unknown',
            'quirk'      => 'unknown',
            'quirk_desc' => 'N/A',
            'class'      => '2-A',
            'birthday'   => 'May 10',
            'height'     => '155cm',
            'bio'        => 'A Hero Course student.',
            'photo'      => 'images/students/fuwa.jpg',
        ],

        'togata' => [
            'name'       => 'Mirio Togata',
            'hero_name'  => 'Lemillion',
            'quirk'      => 'Permeation',
            'quirk_desc' => 'Permeation grants the user the ability to phase their body through all matter.',
            'class'      => '3-B',
            'birthday'   => 'July 15',
            'height'     => '181cm',
            'bio'        => 'A Hero Course student.',
            'photo'      => 'images/students/togata.jpg',
        ],

        'hado' => [
            'name'       => 'Nejire Hado',
            'hero_name'  => 'Nejire Chan',
            'quirk'      => 'Wave Motion',
            'quirk_desc' => 'Wave Motion grants the user the ability to convert their vitality into energy that they can discharge as blast waves.',
            'class'      => '3-A',
            'birthday'   => 'October 6',
            'height'     => '164cm',
            'bio'        => 'A Hero Course student.',
            'photo'      => 'images/students/hado.jpg',
        ],

        'amajiki' => [
            'name'       => 'Tamaki Amajiki',
            'hero_name'  => 'Suneater',
            'quirk'      => 'Manifest',
            'quirk_desc' => 'Manifest grants the user the ability to enhance their body parts with the characteristics of anything they consume.',
            'class'      => '3-A',
            'birthday'   => 'March 4',
            'height'     => '177cm',
            'bio'        => 'A Hero Course student.',
            'photo'      => 'images/students/amajiki.jpg',
        ],

    ];


    // FACULTY
    $faculty = [

        'aizawa' => [
            'name'      => 'Shota Aizawa',
            'hero_name' => 'Eraser Head',
            'quirk'     => 'Erasure',
            'role'      => 'Homeroom Teacher, Heroics',
            'homeroom'  => '1-A',
            'birthday'  => 'November 8',
            'height'    => '183 cm',
            'bio'       => 'An underground pro hero who erases quirks by looking at a target. Strict and logical.',
            'photo'     => 'images/faculty/aizawa.jpg',
        ],

        'allmight' => [
            'name'      => 'Toshinori Yagi',
            'hero_name' => 'All Might',
            'quirk'     => 'One For All',
            'role'      => 'Teacher, Foundational Hero Studies',
            'homeroom'  => '',
            'birthday'  => 'June 10',
            'height'    => '220 cm',
            'bio'       => 'The Symbol of Peace, who became a teacher at U.A. to train the next generation.',
            'photo'     => 'images/faculty/allmight.jpg',
        ],

        'presentmic' => [
            'name'      => 'Hizashi Yamada',
            'hero_name' => 'Present Mic',
            'quirk'     => 'Voice',
            'role'      => 'English Teacher',
            'homeroom'  => '',
            'birthday'  => 'July 7',
            'height'    => '185 cm',
            'bio'       => 'A loud, upbeat pro hero and radio host who teaches English.',
            'photo'     => 'images/faculty/presentmic.jpg',
        ],

        'vladking' => [
            'name'      => 'Sekijiro Kan',
            'hero_name' => 'Vlad King',
            'quirk'     => 'Blood Control',
            'role'      => 'Homeroom Teacher, Class 1-B',
            'homeroom'  => '1-B',
            'birthday'  => 'November 10',
            'height'    => '194 cm',
            'bio'       => 'A pro hero who controls blood. A strict but caring teacher for Class 1-B.',
            'photo'     => 'images/faculty/vladking.jpg',
        ],

        'midnight' => [
            'name'      => 'Nemuri Kayama',
            'hero_name' => 'Midnight',
            'quirk'     => 'Somnambulist',
            'role'      => 'Teacher, Modern Hero Art History',
            'homeroom'  => '',
            'birthday'  => 'March 9',
            'height'    => '175 cm',
            'bio'       => 'A bold pro hero who puts people to sleep with her scent.',
            'photo'     => 'images/faculty/midnight.jpg',
        ],

        'cementoss' => [
            'name'      => 'Ken Ishiyama',
            'hero_name' => 'Cementoss',
            'quirk'     => 'Cement',
            'role'      => 'Teacher, Modern Literature',
            'homeroom'  => '',
            'birthday'  => 'March 22',
            'height'    => '185 cm',
            'bio'       => 'A serious pro hero who makes cement walls and structures. He cares a lot about his students.',
            'photo'     => 'images/faculty/cementoss.jpg',
        ],

        'ectoplasm' => [
            'name'      => 'Ectoplasm',
            'hero_name' => 'Ectoplasm',
            'quirk'     => 'Clones',
            'role'      => 'Teacher, Mathematics',
            'homeroom'  => '',
            'birthday'  => 'March 23',
            'height'    => '180 cm',
            'bio'       => 'A pro hero who creates many clones of himself, and teaches math.',
            'photo'     => 'images/faculty/ectoplasm.jpg',
        ],

        'snipe' => [
            'name'      => 'Snipe',
            'hero_name' => 'Snipe',
            'quirk'     => 'Homing',
            'role'      => 'Teacher, Heroics',
            'homeroom'  => '',
            'birthday'  => 'November 7',
            'height'    => '182 cm',
            'bio'       => 'A cowboy-style pro hero whose bullets always find their target.',
            'photo'     => 'images/faculty/snipe.jpg',
        ],

        'thirteen' => [
            'name'      => 'Anan Kurose',
            'hero_name' => 'Thirteen',
            'quirk'     => 'Black Hole',
            'role'      => 'Teacher, Rescue Training',
            'homeroom'  => '',
            'birthday'  => 'February 3',
            'height'    => '180 cm',
            'bio'       => 'A kind rescue hero who can suck things in and turn them to dust.',
            'photo'     => 'images/faculty/thirteen.jpg',
        ],

        'powerloader' => [
            'name'      => 'Higari Maijima',
            'hero_name' => 'Power Loader',
            'quirk'     => 'Iron Claws',
            'role'      => 'Teacher, Support Course',
            'homeroom'  => '',
            'birthday'  => 'September 17',
            'height'    => '155 cm',
            'bio'       => 'The pro hero in charge of the Support Course Development Studio, where hero gear is made.',
            'photo'     => 'images/faculty/powerloader.jpg',
        ],

        'recoverygirl' => [
            'name'      => 'Chiyo Shuzenji',
            'hero_name' => 'Recovery Girl',
            'quirk'     => 'Healing',
            'role'      => 'School Nurse',
            'homeroom'  => '',
            'birthday'  => 'April 4',
            'height'    => '115 cm',
            'bio'       => 'The school nurse who heals injuries with a kiss. Students must still have the energy to recover.',
            'photo'     => 'images/faculty/recoverygirl.jpg',
        ],

        'nezu' => [
            'name'      => 'Nezu',
            'hero_name' => 'Nezu',
            'quirk'     => 'High Specs',
            'role'      => 'Principal',
            'homeroom'  => '',
            'birthday'  => 'January 1',
            'height'    => '85 cm',
            'bio'       => 'The very smart principal of U.A. High School. He looks like a small animal.',
            'photo'     => 'images/faculty/nezu.jpg',
        ],

    ];


    // FACILITIES
    $facilities = [

        'maingate' => [
            'name'        => 'Main Gate',
            'type'        => 'Entrance',
            'description' => 'The security gate at the front of U.A. High School. Students and staff pass through it every day.',
            'photo'       => 'images/facilities/maingate.jpg',
        ],

        'cafeteria' => [
            'name'        => 'Cafeteria',
            'type'        => 'Dining',
            'description' => 'A large cafeteria run by the pro hero Lunch Rush, serving affordable meals to students and staff.',
            'photo'       => 'images/facilities/cafeteria.png',
        ],

        'usj' => [
            'name'        => 'U.S.J. (Unforeseen Simulation Joint)',
            'type'        => 'Training Facility',
            'description' => 'A huge dome that simulates disasters such as floods, fires, landslides and storms, used for rescue training.',
            'photo'       => 'images/facilities/usj.jpg',
        ],

        'infirmary' => [
            'name'        => 'Infirmary',
            'type'        => 'Medical',
            'description' => 'The nurse\'s office where Recovery Girl treats the injuries of students.',
            'photo'       => 'images/facilities/infirmary.jpg',
        ],

        'heightsalliance' => [
            'name'        => 'Heights Alliance',
            'type'        => 'Dormitory',
            'description' => 'The dormitory buildings where first-year Hero Course students live on campus.',
            'photo'       => 'images/facilities/heightsalliance.jpg',
        ],

        'supportstudio' => [
            'name'        => 'Support Development Studio',
            'type'        => 'Workshop',
            'description' => 'The workshop of the Support Course, managed by Power Loader. Students build and test hero gear here.',
            'photo'       => 'images/facilities/supportstudio.jpg',
        ],

        'pe-grounds' => [
            'name'        => 'P.E. Grounds',
            'type'        => 'Training Facility',
            'description' => 'The P.E. Grounds consist of various locations for various fitness tests.',
            'photo'       => 'images/facilities/pe-grounds.jpg',
        ],

        'sports-festival-stadium' => [
            'name'        => 'Sports Festival Stadium',
            'type'        => 'Stadium',
            'description' => 'The Sports Festival Stadium is the stadium where the U.A. Sports Festival takes place. It\'s located inside the U.A. High School campus',
            'photo'       => 'images/facilities/sports-festival-stadium.jpg',
        ],

    ];


    // CLASSES
    $classes = [

        '1-A' => [
            'name'        => 'Class 1-A',
            'course'      => 'Hero Course',
            'homeroom'    => 'aizawa',
            'description' => 'The first-year Hero Course class of Midoriya, Bakugo, Uraraka and Todoroki.',
        ],

        '1-B' => [
            'name'        => 'Class 1-B',
            'course'      => 'Hero Course',
            'homeroom'    => 'vladking',
            'description' => 'The other first-year Hero Course class, and the friendly rival of Class 1-A.',
        ],

        '1-C' => [
            'name'        => 'Class 1-C',
            'course'      => 'General Education',
            'homeroom'    => '',
            'description' => 'A class of the Department of General Education, which supports students aiming for college and other goals. Hitoshi Shinso belongs here.',
        ],

        '1-D' => [
            'name'        => 'Class 1-D',
            'course'      => 'General Education',
            'homeroom'    => '',
            'description' => 'A class of the Department of General Education.',
        ],

        '1-E' => [
            'name'        => 'Class 1-E',
            'course'      => 'General Education',
            'homeroom'    => '',
            'description' => 'A class of the Department of General Education.',
        ],

        '1-F' => [
            'name'        => 'Class 1-F',
            'course'      => 'Support Course',
            'homeroom'    => '',
            'description' => 'A class of the Department of Support, where students design and build equipment for heroes.',
        ],

        '1-G' => [
            'name'        => 'Class 1-G',
            'course'      => 'Support Course',
            'homeroom'    => '',
            'description' => 'A class of the Department of Support.',
        ],

        '1-H' => [
            'name'        => 'Class 1-H',
            'course'      => 'Support Course',
            'homeroom'    => '',
            'description' => 'A class of the Department of Support. Mei Hatsume belongs here.',
        ],

        '1-I' => [
            'name'        => 'Class 1-I',
            'course'      => 'Management Course',
            'homeroom'    => '',
            'description' => 'A class of the Department of Management, which teaches how to run hero agencies and businesses.',
        ],

        '1-J' => [
            'name'        => 'Class 1-J',
            'course'      => 'Management Course',
            'homeroom'    => '',
            'description' => 'A class of the Department of Management.',
        ],

        '1-K' => [
            'name'        => 'Class 1-K',
            'course'      => 'Management Course',
            'homeroom'    => '',
            'description' => 'A class of the Department of Management.',
        ],

        '2-A' => [
            'name'        => 'Class 2-A',
            'course'      => 'Hero Course',
            'homeroom'    => '',
            'description' => 'A class of the Department of Heroes.',
        ],

        '3-B' => [
            'name'        => 'Class 3-B',
            'course'      => 'Hero Course',
            'homeroom'    => '',
            'description' => 'A class of the Department of Heroes.',
        ],

        '3-A' => [
            'name'        => 'Class 3-A',
            'course'      => 'Hero Course',
            'homeroom'    => '',
            'description' => 'A class of the Department of Heroes.',
        ],

    ];

    // NEWS - the moving bar at the top of the front page and home page
    $news = [
        'Entrance exam applications are open',
        'Sports Festival registration is open',
        'Provisional license exams: results posted',
        'Heights Alliance curfew moved to 10 PM',
        'Pro hero internship board updated',
    ];
?>
