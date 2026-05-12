<?php
session_start();
require "includes/db.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}
//Gets the login request info from the html form
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $dbquery = $pdo->prepare(
        "SELECT id, name, password_hash FROM users WHERE email = :email"
    );
    $dbquery->execute([":email" => $email]);
    $user = $dbquery->fetch();

    //If both field match something in the users db it will send them to the dashboard
    if ($user && password_verify($password, $user["password_hash"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"] = $user["name"];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
	
<head>
    <meta charset="utf-8">
    <title>Login | Easy Phish</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="static/stylesheet.css">
    <link href="/EasyPhish/static/normalize.css" rel="stylesheet">
</head>

<body class="auth-body">

    <div class="auth-container">
        <div class="auth-card">

            <h1>Welcome back</h1>
            <p class="auth-subtitle">
                Log in to continue your phishing awareness training
            </p>

            <!--Basic form to allow users to input their login -->
            <form method="POST" action="login.php">
                <input type="email" name="email" placeholder="Email address" required>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit">Log In</button>
            </form>

            <div class="auth-links">
                <a class="secondary-btn" href="signup.php">Create an account</a>
                <a class="secondary-btn" href="homepage.html">Return to home</a>
            </div>

        </div>
    </div>

</body>
</html>