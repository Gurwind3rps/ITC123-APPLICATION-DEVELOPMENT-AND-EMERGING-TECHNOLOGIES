<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

include 'db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);

    if ($username && $password && $firstname && $lastname) {
        $stmt = $conn->prepare("INSERT INTO userseteeap (Username, Password, Firstname, Lastname, Role) VALUES (?, ?, ?, ?, 'User')");
        $stmt->bind_param("ssss", $username, $password, $firstname, $lastname);
        if ($stmt->execute()) $message = "User added successfully!";
        else $message = "Error: " . $stmt->error;
        $stmt->close();
    } else $message = "All fields are required.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: arial; background: #15516dff; display: flex; justify-content: center; align-items: center; height: 120vh; }
        .container { background: #fff; padding: 20px; border-radius: 10px; width: 450px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        input, button { width: 100%; padding: 15px; margin: 10px 0; }
        button { background: #007BFF; border: none; color: white; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .error { color: red; text-align: center; margin-bottom: 15px; }
        .success { color: green; text-align: center; margin-bottom: 15px; }
        .links { text-align: center; margin-top: 15px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Add User</h2>
    <?php if ($message) {
        $class = strpos($message, 'successfully') !== false ? 'success' : 'error';
        echo "<p class='$class'>$message</p>";
    } ?>
    <form method="post" autocomplete="off">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="text" name="firstname" placeholder="First Name" required>
        <input type="text" name="lastname" placeholder="Last Name" required>
        <button type="submit">Add User</button>
    </form>
    <div class="links">
        <a href="welcome.php">Back to Dashboard</a>
    </div>
</div>
</body>
</html>
