<?php
session_start();
require "includes/db.php"; 

// Checking if the user is logged in and that a session exists, if not -> return user to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

//Loading up how many scenarios the user has completed, then creates an array to store how many passed and failed
$dbquery = $pdo->prepare("SELECT status, COUNT(*) as count FROM scenario_results WHERE user_id = ? GROUP BY status");
$dbquery->execute([$user_id]);
$results = $dbquery->fetchAll(PDO::FETCH_KEY_PAIR);

//If the user hasnt passed/failed/tried any use 0 to prevent errors and collect the data on how many the user hasnt tried
$passed = $results['passed'] ?? 0;
$failed = $results['failed'] ?? 0;
$not_tried = 25 - ($passed + $failed); 
$scompleted = $passed + $failed;

//Get the users current level and if it can't find it, use 1 as default
$dbquery = $pdo->prepare("SELECT current_level FROM user_progress WHERE user_id = ?");
$dbquery->execute([$_SESSION['user_id']]);
$progress = $dbquery->fetch();
$user_lvl = $progress ? $progress['current_level'] : 1;

//Calculates users progress as a percentage out of 100 to use for the stat cards
$level_user_progress = ($user_lvl / 5) * 100;
$scenario_user_progress = ($scompleted / 25) * 100;

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Dashboard | Easy Phish</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Im using JS to check if the user has selected dark mode (from browser storage) and if so it adds dark mode to all the html elements  -->
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>

    <link href="/EasyPhish/static/normalize.css" rel="stylesheet">
		<link href="/EasyPhish/static/stylesheet.css" rel="stylesheet">
</head>

<body>
    <!--  The top bar for the logout button, i might add a logo in the future to go here -->
    <div class="super-top-bar">
    <div class="top-bar-content">
        <span></span></span>
        <span>EasyPhish</span>
        <div class="top-bar-right">
           <a href="logout.php" class="btn-logout"><span>Logout</span></a> 
        </div>
    </div>
</div>

    <!-- Sidebar for clear navigation and links  -->
<div class="app-wrapper">
    <nav class="sidebar">
     <span></span>
        <ul class="nav-links">
            <li class="active"><a href="#">Dashboard</a></li>
            
            <li><a href="levels.php">Phishing Tests</a></li>
            <li><a href="weekly_test.php">Timed Tests - Under Work</a></li>
            <li><a href="#">Profile - Under Work</a></li>
            <li><a href="settings.php">Settings</a></li>
        </ul>
    </nav>
    <!--  Greets users, using their name via php -->
    <main class="main-content">
        <header class="top-header">
            <div class="user-welcome">
                <h1>Hello, <?= $_SESSION['name'] ?? 'User' ?>!</h1>
                <p>Welcome back to your dashboard. Continue building your phishing skills!</p>
            </div>
            
        </header>

    <!-- The stat cards. Shows visually the users progress using css  -->
        <section class="stats-grid">
            <div class="stat-card">
                <div class="card-label">Current Level: </div>
                <div class="card-main">
                    <span class="lvl-number"><?php echo $user_lvl; ?></span>
                    <span></span>
                </div>
                <div class="progress-bar-container">
                
                    <div class="progress-fill" style="width: <?php echo $level_user_progress; ?>%;"></div>
                </div>
            </div>

        <!--  Same thing as the levels except ive put a minimum amount for the progress bar since it would start at 0 and i want it to show the colour of the bar first -->
            <div class="stat-card">
                <div class="card-label">Scenarios Completed: </div>
                <div class="card-main">
                    <span class="check-icon">✓</span>
                    <span class="scen-number"><?php echo $scompleted; ?> <small>/ 25</small></span>
                </div>
                <div class="progress-bar-container">
                    <div class="progress-fill green" style="width: <?php echo max($scenario_user_progress, 1); ?>%;"></div>
                </div>
            </div>
        </section>

    <!-- Basic links to sites that can inform the user about what is phishing and how to spot it in case they want more info  -->
    <div class="dash-btm-cards">
        <div class="help-card">
            <h3>Need Additional Help?</h3>
            <p>Take a look at these links!</p>
            <ul class="help-links">
                <li><a href="https://support.microsoft.com/en-us/security/protect-yourself-from-phishing">Microsoft - How to protect yourself from phishing</a></li>
                <li><a href="https://www.ncsc.gov.uk/collection/phishing-scams/spot-scams">NCSC - How to spot scam emails</a></li>
                <li><a href="https://www.gov.uk/report-suspicious-emails-websites-phishing">UK GOV - Avoid and Report Phishing</a></li>
                <li><a href="https://www.paypal.com/us/cshelp/article/how-do-i-spot-a-fake-fraudulent-or-phishing-paypal-email-or-website-help164">Paypal - How to spot a fake Paypal message or website</a></li>
                <li><a href="https://www.fortinet.com/uk/resources/cyberglossary/types-of-phishing-attacks">Fortinet - 19 types of phishing attacks</a></li>
                <li><a href="https://www.cloudflare.com/en-gb/learning/access-management/phishing-attack/">Cloudfare - What is phishing?</a></li>
                <li><a href="https://www.ibm.com/think/topics/social-engineering">IBM - What is social engineering? </a></li>
            </ul>
        </div>
        
        <!-- Another visual progress section, uses js to create a pie chart  -->
        <div class="graph-card">
                  <h3>Your Progress</h3>
            <div class="chart-container">
            <canvas id="progressChart"></canvas>
        </div>
    </div>
    </div>

    <!-- Not yet done but they are able to access the phishing scenarios from here  -->
        <section class="action-footer">
            <a href="levels.php" class="btn-primary">Start a Scenario →</a>
            <a href="#" class="btn-primary">Add a friend</a>
            <a href="#" class="btn-primary">Leaderboard</a>
        </section>
        
        
<!--  Imports the JS charts library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('progressChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Passed', 'Failed', 'Not Completed'],
        datasets: [{
            data: [<?php echo $passed; ?>, <?php echo $failed; ?>, <?php echo $not_tried; ?>], //Uses the data from scenario results db to put into the chart
            backgroundColor: [
                '#46a394', // Use a green for if they passed a scenario
                '#e57373', // Use red if they failed
                '#e0e0e0'  // Grey if not tried yet
            ],
            borderWidth: 0,
            hoverOffset: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#df9e4e', //Using a colour that shows well on both light and dark mode - adjust later maybe?
                    boxWidth: 10,
                    usePointStyle: true,
                    padding: 20,

                }
            }
        },
        cutout: '70%' // makes the hole in the center larger
    }
});
</script>

        
        
    </main>
</div>

</body>
</html>