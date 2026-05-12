<?php
session_start();
require "includes/db.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Skill Test | Easy Phish</title>
     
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
        
        <!--The accessibility card. For now it can only be used to toggle dark/light theme and log out the user. In the future add font size change etc -->
        <main class="main-content-accessib">
            <div class="accessib-container">
            <h1>Account Accessibility Settings</h1>
            
            <div class="accessib-card">
                <div>
                <div><h2>Appearance Preferences</h2></div>
                <div><p>Change how Easy Phish looks on your screen.</p></div>
                </div>
                <div style="margin-top: 20px;">
                    <button type="button" id="theme-toggle-btn" onclick="toggleTheme()" class="btn-outline">
                        Switch Theme
                    </button>
                </div>
            </div>
            
              <div>
                <div><h2>Want to log out?</h2></div>
             
                </div>
                <div style="margin-top: 20px;">
                    <button type="button" onclick="window.location.href='logout.php'" class="btn-outline">
                        Logout
                    </button>
                </div>
            </div>
            
            </div>
        </main>
    </div>

<script>
// Update the button text on load
function updateButtonText() {
    const btn = document.getElementById('theme-toggle-btn');
    if (document.documentElement.classList.contains('dark-mode')) {
        btn.innerText = "Switch to Light Mode";
    } else {
        btn.innerText = "Switch to Dark Mode";
    }
}

// Perform the toggle
function toggleTheme() {
    const isDark = document.documentElement.classList.toggle('dark-mode');
    
    // Save preference to localStorage
    if (isDark) {
        localStorage.setItem('theme', 'dark');
    } else {
        localStorage.setItem('theme', 'light');
    }
    
    updateButtonText();
}

// Run immediately to set initial button text
updateButtonText();
</script>
</body>
</html>