<?php
session_start();
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "eteeapusersdb");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM userseteeap WHERE Username=? AND Password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['username'] = $row['Username'];
        $_SESSION['role'] = $row['Role'];
        echo "<script>alert('Login successful'); window.location='welcome.php';</script>";
        exit;
    } else {
        $error = "User does not exist, <a href='register.php'>create an account</a>";
    }
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: arial; background: #15516dff; display: flex; justify-content: center; align-items: center; height: 120vh; }
        .container { background: #fff; padding: 20px; border-radius: 10px; width: 450px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        input, button { width: 100%; padding: 15px; margin: 10px 0; }
        button { background: #007BFF; border: none; color: white; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .links { text-align: center; margin-top: 15px; }
        .error { color: red; text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <?php if ($error != '') echo "<div class='error'>$error</div>"; ?>
        <form method="POST" autocomplete="off">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <div class="links">
            <a href="register.php">Create Account</a> | 
            <a href="forgot_password.php">Forgot Password?</a>
        </div>
    </div>
</body>
</html>
