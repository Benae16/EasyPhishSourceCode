<?php
session_start();
require "includes/db.php";

//Gets the data from the form and inserts it into the users db
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]); //gets rid of any spaces
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($name && $email && $password) {
        $hash = password_hash($password, PASSWORD_BCRYPT); //hashes the password so it can be stored securely

        $dbquery = $pdo->prepare(
            "INSERT INTO users (name, email, password_hash)
             VALUES (:name, :email, :hash)"
        );

        try {
            $dbquery->execute([
                ":name" => $name,
                ":email" => $email,
                ":hash" => $hash
            ]);
            header("Location: login.php"); //Sends users to the login page when done
            exit;
        } catch (PDOException $e) {
            $error = "Email already registered"; //Prevents users signing up several times with the same email
        }
    } else {
        $error = "All fields required";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Sign Up | Easy Phish</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="/EasyPhish/static/normalize.css" rel="stylesheet">
		<link href="/EasyPhish/static/stylesheet.css" rel="stylesheet">
</head>

<body class="auth-body">

    <div class="auth-container">
        <div class="auth-card">
            <h1>Create an account</h1>
            <p class="auth-subtitle">
                Learn how to identify and defend against phishing attacks
            </p>

        <!-- Basic form to allow users to signup -->
            <form method="POST" action="signup.php">
                <input type="text" name="name" placeholder="Full name" required>
                <input type="text" name="username" placeholder="User name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit">Create Account</button>
            </form>

            <p class="auth-footer">
                Already have an account?
                <a href="login.php">Log in</a>
                <br><a href="homepage.html">Go to Home instead?</a>
            </p>
        </div>
    </div>

</body>
</html>
