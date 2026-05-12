<?php
session_start();
require "includes/db.php";

$level_finished = $_GET['level'] ?? 1;
$user_id = $_SESSION['user_id'];

// Finds out how many scenarios the user passed in the level
$dbquery = $pdo->prepare("SELECT COUNT(*) FROM scenario_results WHERE user_id = ? AND level_num = ? AND status = 'passed'");
$dbquery->execute([$user_id, $level_finished]);
$score = $dbquery->fetchColumn();

//Makes the score a number out of 100 for accuracy
$accuracy = ($score / 5) * 100;
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Level Complete | Easy Phish</title>
      
      <!-- Uses JS to see if  user has selected dark mode (from browser storage) and if so it adds dark mode to all the html elements  -->
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>

    <link href="static/normalize.css" rel="stylesheet">
    <link href="static/stylesheet.css" rel="stylesheet">
</head>
<body>
    <div class="app-wrapper">
        <main class="main-content" style="display: flex; align-items: center; justify-content: center;">
            <div class="results-card">
                
                <!-- If the accuracy is 100 it will congratulate them and then it checks if the accuracy is below this and congratulate the user accordingly -->
                <h1>Level <?php echo $level_finished; ?> Complete!</h1>
                
                <?php if ($accuracy ===100) :?>
                <p>Great Job! You successfully identified all the phishing threats in this level! </p>
                <?php endif; ?>
                
                <?php if ($accuracy >= 60 and $accuracy <= 80) :?>
                <p>Good Job! You successfully identified most of the phishing threats in this level!</p>
                <?php endif; ?>
                
                <?php if ($accuracy >= 20 and $accuracy <=40) :?>
                <p>Nice Try! You didn't quite get all the scenarios correct but you can always try again!</p>
                <?php endif; ?>
                
                <?php if ($accuracy === 0) :?>
                <p>Unlucky! You didn't get the scenarios right, you should try again and pay attention to the tips!</p>
                
                <?php endif; ?>
                
             
                <!-- Displays the stats from the level -->
                <div class="mini-stats">
                    <div>
                        <div class="mini-stats-score"><?php echo $score; ?>/5</div>
                        <div class="mini-stats-text">Scenarios</div>
                    </div>
                    <div>
                        <div class="mini-stats-score" style="color: <?php echo $accuracy >= 80 ? '#46a394' : '#c62828'; ?>;">
                 <?php echo $accuracy; ?>%
                  </div>
                        <div class="mini-stats-text">Accuracy</div>
                    </div>
                </div>

                <a href="levels.php" class="btn-primary">
                    Return to Level Select
                </a>
               
               <!--The adaptation feature. If the user has done very well in the level (by getting 100%) it reccomends them to skip the next level. -->
               <?php if ($accuracy === 100) :?>
               <?php 
                    $skip_level = $level_finished + 2;
                    if ($skip_level > 5) {
                        $skip_level = 5;
                    }
                    ?>
                    <p>You did so well, we recommend you skip the next level! You can always come back and complete a previous level.</p>
                    <div class="skip-container">
                    <a href="scenario.php?level=<?php echo $skip_level; ?>" class="btn-skip">Go to Level <?php echo $skip_level?></a>
                    </div>
                    <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>