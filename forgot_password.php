<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "eteeapusersdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if (isset($_POST['submit'])) {
    $inputUsername = trim($_POST['username']);

    if (!empty($inputUsername)) {
        $stmt = $conn->prepare("SELECT ID, Username FROM userseteeap WHERE Username=?");
        $stmt->bind_param("s", $inputUsername);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // In real implementation, you would send an email with reset link
            $message = "User found. Please contact admin to reset your password.";
        } else {
            $message = "Username not found.";
        }

        $stmt->close();
    } else {
        $message = "Please enter your username.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: arial; background: #15516dff; display: flex; justify-content: center; align-items: center; height: 120vh; }
        .container { background: #fff; padding: 20px; border-radius: 10px; width: 450px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        input, button { width: 100%; padding: 15px; margin: 10px 0; }
        button { background: #007BFF; border: none; color: white; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .links { text-align: center; margin-top: 15px; }
        .message { text-align: center; margin: 10px 0; color: red; }
    </style>
</head>
<body>
<div class="container">
    <h2>Forgot Password</h2>

    <?php if(!empty($message)): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="username" placeholder="Enter your username" required>
        <button type="submit" name="submit">Submit</button>
    </form>

    <div class="links">
        <a href="index.php">Back to Login</a>
    </div>
</div>
</body>
</html>
