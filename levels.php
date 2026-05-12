<?php
session_start();
require "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Defines all the levels with a basic description. All emojis are unicode as they are free to use and appear on most devices easily
$levels = [
    1 => ["title" => "Email Essentials", "desc" => "Learn to spot basic typos and suspicious senders.", "icon" => "✉"],
    2 => ["title" => "The Sense of Urgency", "desc" => "Continuing the basics, identify threats that use panic and deadlines.", "icon" => "⏰"],
    3 => ["title" => "Link & Domain Mastery", "desc" => "Dive into URL structures and hidden links.", "icon" => "🔗"],
    4 => ["title" => "Advanced Phishing", "desc" => "Explore harder tests involving more advanced phishing techniques.", "icon" => "🎣"],
    5 => ["title" => "Deception & Spoofing", "desc" => "The hardest tests involving look-alike domains.", "icon" => "🕵️️"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Select Level | Easy Phish</title>
        
        <!-- Uses JS to see if  user has selected dark mode (from browser storage) and if so it adds dark mode to all the html elements  -->
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>
    
    <link href="/EasyPhish/static/normalize.css" rel="stylesheet">
    <link href="/EasyPhish/static/stylesheet.css" rel="stylesheet">
</head>
<body>
        <a href="dashboard.php" class="back-to-dash">← Dashboard</a>

<div class="app-wrapper">
    <main class="main-content">
        <header class="section-header">
            <h1>Training Modules</h1>
            <p>Explore any module to test your phishins awareness or revisit a previous level!</p>
        </header>

        <!-- Gets the php level descriptions from above and creates separate cards for each one. -->
        <div class="level-grid">
            <?php foreach ($levels as $num => $details): ?>
                
                <div class="level-card">
                    <div class="level-icon"><?php echo $details['icon']; ?></div>
                    <div class="level-content">
                        <h3>Level <?php echo $num; ?>: <?php echo $details['title']; ?></h3>
                        <p><?php echo $details['desc']; ?></p>
                        
                        <!-- If they choose a certain level the url will show which level they have chosen so it can be loaded up correctly -->
                        <a href="scenario.php?level=<?php echo $num; ?>" class="btn-start">
                            Start Level ->
                        </a>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>
    </main>
</div>

</body>
</html>