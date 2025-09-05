<?php
include "db.php";
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);

    $stmt = $conn->prepare("SELECT * FROM userseteeap WHERE Username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "Username already exists";
    } else {
        $stmt = $conn->prepare("INSERT INTO userseteeap (Username, Password, Firstname, Lastname, Role) VALUES (?, ?, ?, ?, 'user')");
        $stmt->bind_param("ssss", $username, $password, $firstname, $lastname);
        if ($stmt->execute()) {
            $success = "Registration success, <a href='index.php'>Login here</a>";
        } else {
            $error = "Error during registration";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: arial; background: #15516dff; display: flex; justify-content: center; align-items: center; height: 120vh; }
        .container { background: #fff; padding: 20px; border-radius: 10px; width: 450px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        input, button { width: 100%; padding: 15px; margin: 10px 0; }
        button { background: #007BFF; border: none; color: white; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .links { text-align: center; margin-top: 15px; }
        .error { color: red; text-align: center; margin-bottom: 15px; }
        .success { color: green; text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Create Account</h2>
    <?php 
        if($error != "") { echo "<div class='error'>$error</div>"; } 
        if($success != "") { echo "<div class='success'>$success</div>"; } 
    ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" autocomplete="off" required>
        <input type="password" name="password" placeholder="Password" autocomplete="off" required>
        <input type="text" name="firstname" placeholder="First Name" autocomplete="off" required>
        <input type="text" name="lastname" placeholder="Last Name" autocomplete="off" required>
        <button type="submit">Register</button>
    </form>
    <div class="links">
        <a href="index.php">Back to Login</a>
    </div>
</div>
</body>
</html>
