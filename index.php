<!DOCTYPE html>
<html>
<head>
    <title>Definitely Not Suspicious</title>
    <style>
        body {
            background: #111;
            color: #00ff99;
            font-family: Consolas, monospace;
            text-align: center;
            margin-top: 100px;
        }
        .box {
            background: #1e1e1e;
            padding: 30px;
            border-radius: 15px;
            display: inline-block;
            box-shadow: 0 0 20px lime;
        }
        h1 {
            color: cyan;
        }
    </style>
</head>
<body>

<div class="box">

<?php
$messages = [
    "👀 We know you're inspecting the source code.",
    "🚨 FBI has been notified... Just kidding. Or am I?",
    "🍕 404 Motivation Not Found.",
    "💀 Your code compiled... somehow.",
    "🐛 Congrats! You fixed one bug and created three more.",
    "☕ Programmer detected. Coffee level: Critical.",
    "🧠 Segmentation fault (core dumped).",
    "🎲 Random success is still success.",
    "🫡 Hello, future Google employee.",
    "🤖 Beep boop... I'm definitely not sentient."
];

$fortune = $messages[array_rand($messages)];

echo "<h1>Welcome, Human!</h1>";
echo "<h2>$fortune</h2>";

echo "<hr>";

echo "<p>Current Time: <b>" . date("h:i:s A") . "</b></p>";

echo "<p>Server thinks you're visiting from:</p>";
echo "<h3>" . $_SERVER['REMOTE_ADDR'] . "</h3>";

$chance = rand(1,100);

if($chance <= 5){
    echo "<h2 style='color:red;'>💥 Critical Error: Keyboard not found. Press F1 to continue.</h2>";
}
elseif($chance <= 15){
    echo "<h2 style='color:yellow;'>⚠ Warning: Your bugs are reproducing.</h2>";
}
else{
    echo "<h2 style='color:lime;'>✅ System Status: Running on hopes and Stack Overflow.</h2>";
}
?>

<br><br>

<button onclick="alert('Nice try. This button does absolutely nothing 😂')">
    Don't Click Me
</button>

</div>

</body>
</html>