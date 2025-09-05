<?php
session_start();
include "db.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM userseteeap WHERE Username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if ($password === $row['Password']) {
            $_SESSION['username'] = $row['Username'];
            $_SESSION['role'] = $row['Role'];
            echo "<script>
                    alert('Login successful');
                    window.location.href='welcome.php';
                  </script>";
            exit;
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "User does not exist, create an account";
    }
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
    <?php if($error != "") { echo "<div class='error'>$error</div>"; } ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" autocomplete="off" required>
        <input type="password" name="password" placeholder="Password" autocomplete="off" required>
        <button type="submit">Login</button>
    </form>
    <div class="links">
        <a href="register.php">Create Account</a> | 
        <a href="forgotpw.php">Forgot Password?</a>
    </div>
</div>
</body>
</html>
