<?php
// Array of quotes
$quotes = [
    "The best way to predict the future is to create it.",
    "Stay hungry, stay foolish.",
    "Code is like humor. When you have to explain it, it’s bad.",
    "Simplicity is the soul of efficiency.",
    "In the middle of difficulty lies opportunity.",
    "Dream big. Code bigger.",
    "Debugging is like being the detective in a crime movie where you are also the murderer."
];

// Pick a random quote
$quote = $quotes[array_rand($quotes)];

// Generate two random colors for gradient
$color1 = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
$color2 = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Super Cool PHP Quote</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap');

        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Orbitron', sans-serif;
            background: linear-gradient(45deg, <?= $color1 ?>, <?= $color2 ?>);
            background-size: 400% 400%;
            animation: gradientBG 10s ease infinite;
            color: white;
        }

        @keyframes gradientBG {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }

        .quote-box {
            text-align: center;
            padding: 30px 50px;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 20px;
            box-shadow: 0 0 30px white;
            animation: glowText 2s ease-in-out infinite alternate;
        }

        @keyframes glowText {
            0% {text-shadow: 0 0 5px white, 0 0 10px <?= $color1 ?>, 0 0 20px <?= $color2 ?>;}
            100% {text-shadow: 0 0 20px white, 0 0 40px <?= $color1 ?>, 0 0 60px <?= $color2 ?>;}
        }

        h1 {
            font-size: 2em;
            margin-bottom: 20px;
        }

        p {
            font-size: 1em;
            opacity: 0.8;
        }

        button {
            padding: 10px 20px;
            font-size: 1em;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            background: white;
            color: black;
            transition: all 0.3s;
        }

        button:hover {
            transform: scale(1.1);
            background: #fff;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="quote-box">
        <h1><?= $quote ?></h1>
        <p>Refresh the page or click below for a new vibe!</p>
        <form method="get">
            <button type="submit">New Quote</button>
        </form>
    </div>
</body>
</html>