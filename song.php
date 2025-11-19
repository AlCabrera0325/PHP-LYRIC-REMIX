<?php
// Ayson, Jose Miguel E.
// WD-203

// song title and artist
$title = "I Won't Go Home Without You";
$artist = "Maroon 5";

// number of verses and how many times the chorus repeats
$verses_count = 4;
$chorus_repeat = 2;

// arrays containing nouns, verbs, and adjectives used in the song
$nouns = ["breath", "night", "words", "things", "chance", "weight"];
$verbs = ["stay", "listen", "cry", "make", "feel", "go"];
$adjs = ["broken", "hard", "unspoken", "awake"];

// chorus lines
$chorus = [
    "It's not over tonight",
    "Just give me one more chance to make it right",
    "I may not make it through the night",
    "I won't go home without you"
];

// verses of the song, each verse is an array of lines
$verses = [
    [
        "I asked her to ".$verbs[0],
        "But she wouldn't ".$verbs[1],
        "And she left before I had the ".$nouns[2]." to say, oh",
        "The ".$nouns[0]." that would mend the ".$adjs[0]." ".$nouns[3],
        "But now it's far too late, she's gone away"
    ],
    [
        "Every ".$nouns[1]." you ".$verbs[2]." yourself to sleep",
        "Thinking: 'Why does this happen to me?'",
        "Why does every moment have to be so ".$adjs[1]."?",
        "Hard to ".$verbs[3]." that"
    ],
    [
        "The taste of her ".$nouns[4],
        "I'll never get over",
        "The noises that you made kept me ".$adjs[3],
        "The ".$nouns[5]." of the things that remained ".$adjs[2],
        "Built up so much it crushed us everyday"
    ],
    [
        "Of all the things I felt but never really shown",
        "Perhaps the worst is that I ever let you ".$verbs[5],
        "I should not ever let you ".$verbs[5].", oh, oh, oh"
    ]
];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title><?php echo $title." - ".$artist; ?></title>
<style>
/* basic styling for the page */
body{font-family:Arial,sans-serif;background:#000;color:#fff;margin:0;padding:0;}
.container{max-width:700px;margin:50px auto;background:#e74c3c;padding:30px;border-radius:10px;text-align:center;}
h1{font-weight:bold;font-size:36px;margin-bottom:20px;}
h2{margin-top:30px;}
.verse-line{margin:8px 0;font-size:18px;line-height:1.5;}
.chorus{font-weight:bold;margin:20px 0;}
.meta-info{font-style:italic;margin-bottom:20px;border-bottom:1px solid rgba(255,255,255,0.3);padding-bottom:10px;}
.highlight{background:rgba(255,255,255,0.2);color:yellow;padding:0 4px;border-radius:3px;}
</style>
</head>
<body>
<div class="container">
<h1><?php echo $title;?></h1>
<p class="meta-info">Artist: <?php echo $artist;?></p>

<?php
// loop through all verses
for($v=0;$v<$verses_count;$v++){
    echo "<h2>Verse ".($v+1)."</h2>"; // display verse number

    // loop through each line in the verse
    foreach($verses[$v] as $line){
        // split line into individual words
        $words = explode(" ", $line);
        $newline = "";

        // loop through each word
        foreach($words as $w){
            // remove punctuation for comparison
            $clean = preg_replace("/[^a-zA-Z]/","",$w);

            // check if word is a noun, verb, or adjective
            if(in_array(strtolower($clean), $nouns) || in_array(strtolower($clean), $verbs) || in_array(strtolower($clean), $adjs)){
                // highlight the word
                $w = "<span class='highlight'>".$w."</span>";
            }
            // rebuild the line with highlighted words
            $newline .= $w." ";
        }

        // display the line
        echo "<p class='verse-line'>".$newline."</p>";
    }

    // show chorus after every verse except the last
    if($v<$verses_count-1){
        echo "<div class='chorus'>";
        for($i=0;$i<$chorus_repeat;$i++){
            foreach($chorus as $line){
                $words = explode(" ", $line);
                $newline = "";
                foreach($words as $w){
                    $clean = preg_replace("/[^a-zA-Z]/","",$w);
                    if(in_array(strtolower($clean), $nouns) || in_array(strtolower($clean), $verbs) || in_array(strtolower($clean), $adjs)){
                        $w = "<span class='highlight'>".$w."</span>";
                    }
                    $newline .= $w." ";
                }
                // display chorus line
                echo "<p>".$newline."</p>";
            }
        }
        echo "</div>";
    }
}
?>

<h2>Final Chorus / Outro</h2>
<div class="chorus">
<?php
// repeat final chorus 3 times
for($j=0;$j<3;$j++){
    foreach($chorus as $line){
        $words = explode(" ", $line);
        $newline = "";
        foreach($words as $w){
            $clean = preg_replace("/[^a-zA-Z]/","",$w);
            if(in_array(strtolower($clean), $nouns) || in_array(strtolower($clean), $verbs) || in_array(strtolower($clean), $adjs)){
                $w = "<span class='highlight'>".$w."</span>";
            }
            $newline .= $w." ";
        }
        echo "<p>".$newline."</p>";
    }
}
?>
</div>
</div>
</body>
</html>
