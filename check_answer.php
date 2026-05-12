<?php
//This file is for checking the answer of a scenario after it has been submitted - it compares the users answer to whats in the database and if its the same it will come back and inform the user. Its also needed to increment each scenario and find out if its the last one in the level
session_start();
require "includes/db.php";

// Tells the browser that the response is going to be returned in json instead of plain text
header('Content-Type: application/json');

//Checks the user was logged in and that the correct scenario was identified
if (!isset($_SESSION['user_id']) || !isset($_POST['scenario_id'])) {
    echo json_encode(['error' => 'Not logged in or missing data']);
    exit();
}

$user_id = $_SESSION['user_id'];
$scenario_id = $_POST['scenario_id'];
$user_choice = (int)$_POST['choice'];

// Gets the data from the scenario that was being played
$dbquery = $pdo->prepare("SELECT * FROM scenarios WHERE id = ?");
$dbquery->execute([$scenario_id]);
$scenario = $dbquery->fetch();

if (!$scenario) {
    echo json_encode(['error' => 'Scenario not found']);
    exit();
}

// Checks if the user was correct then stores it in a variable
$is_correct = ($user_choice === (int)$scenario['is_phish']);
$status = $is_correct ? 'passed' : 'failed';

// Stores the result (if they were correct or not) into the scenario results db
$dbquery = $pdo->prepare("INSERT INTO scenario_results (user_id, level_num, scenario_num, status) 
                       VALUES (?, ?, ?, ?) 
                       ON DUPLICATE KEY UPDATE status = ?");
$dbquery->execute([
    $user_id, 
    $scenario['level_num'], 
    $scenario['scenario_num'], 
    $status, 
    $status
]);

// Checks if the scenario the user just completed was the final one in that level
$current_lvl = (int)$scenario['level_num'];
$current_scn = (int)$scenario['scenario_num'];
$is_last_scenario = ($current_scn === 5);

//If it was the last scenario in the level, it changes their current level to go up by 1 - used for progress tracking
if ($is_last_scenario) {
    $next_lvl = $current_lvl + 1;
    $update = $pdo->prepare("UPDATE user_progress SET current_level = ?, current_scenario = 1 WHERE user_id = ?");
    $update->execute([$next_lvl, $user_id]);
} else {
    //If it wasnt the last scenario it changes the scenario to go to the final one
    $next_scn = $current_scn + 1;
    $update = $pdo->prepare("UPDATE user_progress SET current_scenario = ? WHERE user_id = ?");
    $update->execute([$next_scn, $user_id]);
}

// Sends the data back to the scenarios page in JSON so that multiple pieces of data can be sent at once 
echo json_encode([
    'is_correct' => $is_correct,
    'explanation' => $scenario['explanation'] ?? 'No explanation provided.', 
    'is_last' => $is_last_scenario, 
    'level' => $current_lvl
]);
exit();