<?php
session_start();
require "includes/db.php";

// Checking if the user is logged in and that a session exists, if not -> return user to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];


// Checking if a specific level was clicked by checking the URL
if (isset($_GET['level'])) {
    $current_lvl = (int)$_GET['level']; //Makes it an integer to prevent attacks
    $current_scn = 1; 
} else {
   
}

// Gets the users current progress from the user progress db
$dbquery = $pdo->prepare("SELECT current_level, current_scenario FROM user_progress WHERE user_id = ?");
$dbquery->execute([$user_id]);
$progress = $dbquery->fetch();

// if user has not made any progress yet (new user), set them up with level 1 scenario 1
if (!$progress) {
    $insert = $pdo->prepare("INSERT INTO user_progress (user_id) VALUES (?)");
    $insert->execute([$user_id]);
    $current_lvl = 1;
    $current_scn = 1;
} else { //If they do have progress, loads up their progress
    $current_lvl = (int)$_GET['level'];
    $current_scn = $progress['current_scenario'];
}

// Gets the content for the specific scenario from the scenariod db
$dbquery = $pdo->prepare("SELECT * FROM scenarios WHERE level_num = ? AND scenario_num = ?");
$dbquery->execute([$current_lvl, $current_scn]);
$scenario = $dbquery->fetch();

// If there are no more scenarios, give them a link to go back to dash
if (!$scenario) {
    die("Congratulations! You have completed all available training. <a href='dashboard.php'>Back to Dashboard</a>");
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Training | Easy Phish</title>
        
        <!-- Uses JS to see if  user has selected dark mode (from browser storage) and if so it adds dark mode to all the html elements  -->
       <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="/EasyPhish/static/normalize.css" rel="stylesheet">
    <link href="/EasyPhish/static/stylesheet.css" rel="stylesheet">
</head>
<body>
<div class="super-top-bar">
    <div class="top-bar-content">
    <span></span>
    <div class="disclaimer">ALL SCENARIOS ARE FAKE</div> <!-- Disclaimer for ethical reasons to reassure users the content is fake  -->
    <span></span>
    </div>
</div>
<div class="app-wrapper">
    <nav class="sidebar-scenarios"> <!-- Uses a separate sidebar CSS from dashboard because of UI issues  -->
        <ul class="nav-links">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li class="active"><a href="scenario.php">Training</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

       
    <main class="main-content-scenarios">
       <!-- Just sets up the scenario by getting the level num and scen num to display to the user  -->
        <header class="scenario-header">
            <div class="header-info">
                <h2>Level <?php echo $scenario['level_num']; ?>: Simulation #<?php echo $scenario['scenario_num']; ?></h2>
                <p>Analyze the email below. Is it a legitimate email or a phishing threat?</p>
            </div>
            
            <!-- Uses POST to send data to check_answer.php which will mark if the answer was correct or not  -->
            <form action="check_answer.php" method="POST" class="decision-zone">
                <input type="hidden" name="scenario_id" value="<?php echo $scenario['id']; ?>">
                <div class="action-buttons">
        <button type="button" onclick="submitAnswer(0)" class="btn-safe">Mark as Safe</button>
        <button type="button" onclick="submitAnswer(1)" class="btn-phish">Report Phish</button>
        </div>
            </form>
        </header>


        <!-- Uses CSS to set up a container that is meant to simulate an email  -->
        <div class="email-container">
            <div class="email-meta">
                <!-- I use htmlspecialchars a lot as it converts special character such as "<" into html to prevent XSS attacks  -->
                <div class="email-subject"><?php echo htmlspecialchars($scenario['subject']); ?></div>
                
                <div class="sender-info">
                    <div class="avatar"><?php echo substr($scenario['sender_name'], 0, 1); ?></div> <!-- Makes the avatar of the "sender" the first letter of their name to simulate a real account -->
                    <div class="sender-details">
                        <strong><?php echo htmlspecialchars($scenario['sender_name']); ?></strong> 
                        <span>&lt;<?php echo htmlspecialchars($scenario['sender_email']); ?>&gt;</span>
                        <br><small>To: <?php echo htmlspecialchars($_SESSION['name']); ?> (you)</small>
                    </div>
                </div>
            </div>

    
        <!-- Loads the content of the scenario from my scenarios db  -->
            <div class="email-body">
                <?php echo $scenario['body_content']; ?>
        <div class="email-btn-container">
            
        <a href="<?php echo $scenario['target_url']; ?>" 
           onclick="event.preventDefault(); alert('In a real attack, clicking this could be dangerous.');"
           class="email-btn"> <!-- Prevents the user from being taken to the fake link site by blocking it  -->
           <?php echo $scenario['button_text'] ?? 'Click Here'; ?>
        </a>
    </div>
            </div>
        </div>

        <!-- If no hint was given in my db it will automatically put no tip needed  -->
        <div class="hint-box">
            <strong>💡 Pro-Tip:</strong> <?php echo htmlspecialchars($scenario['tiphelp'] ?? 'No Tip needed!'); ?>
        </div>






<!-- Once the user has submitted their choice, it opens up a feedback box and keeps it invisible until that is done -->
<div id="feedback-container" class="feedback-container"> 
    <h3 id="feedback-title"></h3>
    <p id="feedback-text"></p>
    <button onclick="location.reload();" class="btn-primary">Continue -></button>
</div>


    </main>
</div>



</body>
</html>

<!-- Once the user has submitted a choice, this JS is ran -->
<script>
function submitAnswer(choice) {
    const scenarioId = document.querySelector('input[name="scenario_id"]').value;
    //Adds the users answer and scenario to send to check_answer.php
    const formData = new FormData();
    formData.append('choice', choice);
    formData.append('scenario_id', scenarioId);

    fetch('check_answer.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json()) //Converts the response from check answer into JSON 
    .then(data => {
        const container = document.getElementById('feedback-container');
        const title = document.getElementById('feedback-title');
        const text = document.getElementById('feedback-text');
        const continueBtn = container.querySelector('button'); // Gets the continue button

        container.style.display = 'block';
        
        // If the answer is incorrect it displays a green background colour and attaches the explanation which is from the scenarios db
        if (data.is_correct) {
            container.style.backgroundColor =  'rgb(105 184 111)';
            title.innerText = "✅ Correct!";
            text.innerText = data.explanation;
    
        } else { //If incorrect it shows a red background. The emojis are unicode so they can be seen on most devices and are free to use
            container.style.backgroundColor = 'rgb(171 2 27)';
            title.innerText = "❌ Incorrect";
               title.style.color = 'white';
               text.style.color = 'white';
               text.innerText = data.explanation;
        
        }
        
    

        //  If it was the last scenario, takes the user to the results page, loading up the data saved from that level
        if (data.is_last) {
            continueBtn.innerText = "See Level Results ->";
            continueBtn.onclick = function() {
                window.location.href = "results.php?level=" + data.level;
            };
        } else {
            continueBtn.onclick = function() {
                location.reload();
            };
        }
        
        document.querySelector('.action-buttons').style.display = 'none';
    });
}
</script>


