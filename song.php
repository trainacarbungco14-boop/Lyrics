<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I Like Me Better - Song Lyrics</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            color: #333;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        h1 {
            text-align: center;
            margin-top: 30px;
            font-size: 36px;
            font-weight: normal;
        }

        p {
            text-align: center;
            font-size: 18px;
            margin: 10px 0;
        }

        h2 {
            text-align: center;
            font-size: 24px;
            margin: 20px 0 10px 0;
        }

        .chorus {
            font-weight: bold;
            color: #333;
        }

        .bridge {
            font-style: italic;
            color: #666;
        }

        .spacer {
            margin-top: 30px;
        }
    </style>
</head>
<body>

<?php
    // Basic String Variables
    $title = "I Like Me Better";
    $artist = "Lauv";
    $mood = "Upbeat, Joyous, and Uplifting";

    //Numeric Variables
    $verseCount = 2;
    $repeatChorus = 4;  // Total choruses including the final one

    //Arrays for Nouns, Verbs, and Adjectives
    $nouns = ["love", "New York City", "coffee", "hours", "time", "room", "ceiling", "day", "bed", "you", "me", "feelings", "bridge"];
    $verbs = ["be", "know", "am", "stay", "like", "knew", "got", "wakin", "lay", "pass", "get", "talkin", "tell"];
    $adjectives = ["young", "good", "drunk", "long", "first", "better", "too much", "awhile"];

    //Verbs, nouns, and adjectives
    $verse1 = [
        "To " . $verbs[0] . " " . $adjectives[0] . " and in " . $nouns[0] . " in " . $nouns[1], 
        "To not " . $verbs[1] . " who I am but still " . $verbs[1] . " that I'm " . $adjectives[1] . " as you're here with me", 
        "To " . $verbs[0] . " " . $adjectives[2] . " and in " . $nouns[0] . " in " . $nouns[1], 
        "Midnight into morning " . $nouns[2], 
        "Burnin' through the " . $nouns[3] . " " . $verbs[11] . " (Damn)"
    ];

    $verse2 = [
        "I don't " . $verbs[1] . " what it is, but I got that " . $nouns[11], 
        "Wakin' up in this " . $nouns[8] . " next to " . $nouns[9] . ", swear the " . $nouns[5] . ", yeah, it got no " . $nouns[6], 
        "If we " . $verbs[8] . ", let the " . $nouns[7] . " just pass us by", 
        "I might get to too much " . $verbs[11], 
        "I might have to " . $verbs[12] . " you somethin' (Damn)" 
    ];

    $chorus = [
        "I $verbs[4] me better when I'm with " . $nouns[9], 
        "I $verbs[4] me better when I'm with " . $nouns[9], 
        "I knew from the first time", 
        "I'd stay for a long time 'cause", 
        "I $verbs[4] me better when", 
        "I $verbs[4] me better when I'm with " . $nouns[9] 
    ];

    $bridge = [
        "Stay awhile, stay awhile, stay here with " . $nouns[4], 
        "Stay awhile, stay awhile, oh",
        "Stay awhile, stay awhile, stay here with " . $nouns[5], 
        "Lay here with " . $nouns[6] . ", ayy, ayy, ooh" 
    ];

    $drop = [
        "(I $verbs[4] me, I $verbs[4] me)", 
        "(Look who you made me, made me, oh no)", 
        "Better when", 
        "I $verbs[4] me better when I'm with " . $nouns[9]
    ];

    // Display Song Title, Artist, and Mood
    echo "<h1>" . $title . "</h1>";
    echo "<p><strong>Artist:</strong> " . $artist . "</p>";
    echo "<p><strong>Mood:</strong> " . $mood . "</p>";

    // Display Verse 1
    echo "<h2>Verse 1</h2>";
    foreach ($verse1 as $line) {
        echo "<p>" . $line . "</p>";
    }

    // Display Chorus
    echo "<h2>Chorus</h2>";
    foreach ($chorus as $line) {
        echo "<p class='chorus'>" . $line . "</p>";
    }

    // Display Verse 2
    echo "<h2>Verse 2</h2>";
    foreach ($verse2 as $line) {
        echo "<p>" . $line . "</p>";
    }

    // Display Chorus (again)
    echo "<h2>Chorus</h2>";
    foreach ($chorus as $line) {
        echo "<p class='chorus'>" . $line . "</p>";
    }

    // Display Bridge
    echo "<h2>Bridge</h2>";
    foreach ($bridge as $line) {
        echo "<p class='bridge'>" . $line . "</p>";
    }

    // Display Drop Section
    echo "<h2>Drop</h2>";
    foreach ($drop as $line) {
        echo "<p>" . $line . "</p>";
    }

    echo "<p class='spacer'></p>";  

    // Display Final Chorus
    echo "<h2>Final Chorus</h2>";
    foreach ($chorus as $line) {
        echo "<p class='chorus'>" . $line . "</p>";
    }


    echo "<p class='spacer'></p>";  

    $totalLines = $verseCount + ($repeatChorus + 1);  
    echo "<p>We have $verseCount verses and the chorus will repeat $repeatChorus times.</p>"; 


    echo "<p>Total lines in the song (verses + choruses): $totalLines</p>"; 
?>

</body>
</html>
