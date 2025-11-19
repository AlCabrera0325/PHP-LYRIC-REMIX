<?php
//Cabrera, Al Francis S.
//WD-203

// basic Variables (5)
$artist = "Bill Withers (Feat. Grover Washington, Jr.)";
$title = "Just the Two of Us";
$nounLove = "love"; // Storing a frequently used word
$nounCastle = "castles"; // Another frequently used word
$adjectiveCrystal = "crystal"; // Reused adjective

// numeric Variables  and Operators (2)
$verseCount = 3; // total number of verses
$repeatChorus = 2; // times the main line of the chorus repeats

// numeric operation
$totalLines = $verseCount * $repeatChorus;

// array of nouns
$nouns = [
    "raindrops",  // Index 0
    "beauty",     // Index 1
    "sun",        // Index 2
    "rainbows",   // Index 3
    "mind",       // Index 4
    "water"       // Index 5
];

// array of verbs
$verbs = [
    "fall",       // Index 0
    "shining",    // Index 1
    "think",      // Index 2
    "spend",      // Index 3
    "make",       // Index 4
    "try"         // Index 5
];

// array of Adjectives
$adjectives = [
    $adjectiveCrystal, // Index 0: using a variable from above
    "wasted",          // Index 1
    "good",            // Index 2
    "big"              // Index 3
];

// arrays of song sections 

// main Chorus lines
$chorusLines = [
    "Just the two of us",
    "We can " . $verbs[4] . " it if we " . $verbs[5] // "make it if we try"
];

// verse lines as a multidimensional array (Verse 1, Verse 2, Verse 3)
$verses = [
    // verse 1
    [
        "I see the " . $adjectives[0] . " " . $nouns[0] . " " . $verbs[0], // Line 1: I see the crystal raindrops fall
        "And the " . $nouns[1] . " of it all",
        "Is when the " . $nouns[2] . " comes " . $verbs[1] . " through", // Line 3: sun comes shining through
        "To " . $verbs[4] . " those " . $nouns[3] . " in my " . $nouns[4], // Line 4: make those rainbows in my mind
        "When I " . $verbs[2] . " of you sometime",
        "And I wanna " . $verbs[3] . " some time with you" // Line 6: spend some time with you
    ],
    // verse 2
    [
        "We look for " . $nounLove . ", no time for tears",
        $adjectives[1] . " " . $nouns[5] . "'s all that is", // Line 2: Wasted water's all that is
        "And it don't " . $verbs[4] . " no flowers grow",
        $adjectives[2] . " things might come to those who wait",
        "Not for those who wait too late",
        "We gotta go for all we know"
    ],
    // verse 3
    [
        "I hear the " . $adjectives[0] . " " . $nouns[0] . " " . $verbs[0], // Line 1: I hear the crystal raindrops fall
        "On the window down the hall",
        "And it becomes the morning dew",
        "And darling when the morning comes",
        "And I see the morning sun",
        "I wanna be the one with you"
    ]
];

// examples of Type Juggling

// string to Numeric conversion (Addition) 
$jugglingExample1 = "The main chorus repeats " . $repeatChorus . " times.";

// numeric to String conversion (Concatenation)
$jugglingExample2 = "A total of " . $totalLines . " key verse lines programmed."; 

// output HTML 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Lyric Remix: <?php echo $title; ?></title>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap');


    body {
        background-color: #191414; 
        color: #fff; 
        font-family: 'Montserrat', sans-serif; 
        line-height: 1.6;
        margin: 0;
        padding: 0;
        text-align: center;
    }

    .container {
        max-width: 700px;
        margin: auto;
        background: #1db954; 
        padding: 20px;
        border-radius: 20px; 
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3); 
    }

    h1 {
        font-size: 3em; 
        color: #fff;
        margin-bottom: 20px;
        font-weight: 700; 
    }

    .meta-info {
        font-size: 1.2em;
        color: #b3b3b3; 
        margin-bottom: 30px;
    }

    h2 {
        font-size: 1.5em; 
        color: #b3b3b3; 
        margin-top: 20px;
        text-transform: uppercase; 
    }

    .verse-line {
        font-size: 1.3em;
        margin-bottom: 10px;
        color: #e6e6e6; 
        font-weight: 300; 
        line-height: 1.5;
        font-style: italic;
    }

    .chorus {
        font-weight: 600;
        color: #fff;
        margin: 20px 0;
        padding-left: 0;
        font-size: 1.5em;
    }


    .btn-play {
        background-color: #1db954; 
        color: white;
        border: none;
        padding: 10px 30px;
        font-size: 1.2em;
        border-radius: 50px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-top: 30px;
    }

    .btn-play:hover {
        background-color: #1ed760; 
    }


    .final-chorus {
        background: #121212; 
        padding: 20px;
        border-radius: 10px;
        margin-top: 40px;
    }

    .final-chorus p {
        font-size: 1.5em;
        color: #fff;
        line-height: 1.8;
        font-weight: 400;
    }
</style>


</head>
<body>
    <div class="container">
        <h1><?php echo $title; ?></h1>
        <p class="meta-info">Artist: <?php echo $artist; ?></p>
        
        <?php
        // use a loop to repeat through the verses array
        for ($i = 0; $i < $verseCount; $i++) {
            
            // display verse
            echo "<h2><span style='color: #888;'>Verse " . ($i + 1) . "</span></h2>";
            foreach ($verses[$i] as $line) {
                echo "<p class='verse-line'>" . $line . "</p>\n";
            }

            // display chorus
            if ($i < 2) { 
                echo "<div class='chorus'>";
                for ($j = 0; $j < $repeatChorus; $j++) {
                    echo "<p>" . $chorusLines[0] . "</p>"; // "Just the two of us"
                    echo "<p>" . $chorusLines[1] . "</p>"; // "We can make it if we try"
                }
                $finalLine = $chorusLines[0]; // Start with "Just the two of us"
                $finalLine .= "<br>Building "; 
                
                if ($i == 0) { // Verse 1
                    $finalLine .= $nounCastle . " in the sky";
                } elseif ($i == 1) { // Verse 2
                    $finalLine .= "them " . $nounCastle . " in the sky";
                }
                
                echo "<p style='margin-top: 8px;'>" . $finalLine . "</p>";
                echo "<p>" . $chorusLines[0] . "</p>"; // "Just the two of us"
                echo "<p>You and I</p>";
                echo "</div>";
            }
            

            if ($i == 2) {
                echo "<div class='chorus'>";
                for ($j = 0; $j < $repeatChorus; $j++) {
                    echo "<p>" . $chorusLines[0] . "</p>"; // "Just the two of us"
                    echo "<p>" . $chorusLines[1] . "</p>"; // "We can make it if we try"
                }
                
                $finalLine = $chorusLines[0]; 
                $finalLine .= "<br>Building " . $adjectives[3] . " " . $nounCastle . " way on high"; // Verse 3 version
                
                echo "<p style='margin-top: 8px;'>" . $finalLine . "</p>";
                echo "<p>" . $chorusLines[0] . "</p>";
                echo "<p>You and I</p>";
                echo "</div>";
            }
        }
        ?>

        <h2 style="color: #888;">Bridge/Outro</h2>
        <div class='chorus'>
            <p><?php echo $chorusLines[0]; ?></p>
            <p style="font-style: normal;">(We can make it, <?php echo $chorusLines[0]; ?>)</p>
            <p>Let's get it together baby (yeah)</p>
            
            <?php 
            // using loop to display the repeated lines from the outro
            for ($k = 0; $k < 6; $k++) {
                echo "<p>(" . $chorusLines[0] . ")</p>";
                echo "<p>(We can make it, " . $chorusLines[0] . ")</p>";
            }
            // final line from the lyrics
            echo "<p>(" . $chorusLines[0] . ")</p>"; 
            ?>
        </div>
    </div>
</body>
</html>