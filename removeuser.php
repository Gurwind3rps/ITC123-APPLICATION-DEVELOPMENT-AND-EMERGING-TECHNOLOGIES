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

// Ensure only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin') {
    header("Location: index.php");
    exit();
}

// Remove single user
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM userseteeap WHERE ID=? AND role != 'Admin'");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    header("Location: removeuser.php");
    exit();
}

// Clear all users except admin
if (isset($_POST['clear_all'])) {
    $conn->query("DELETE FROM userseteeap WHERE role != 'Admin'");
    header("Location: removeuser.php");
    exit();
}

// Fetch users (excluding admin)
$result = $conn->query("SELECT ID, Username, Firstname, Lastname FROM userseteeap WHERE role != 'Admin'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Remove Users</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: arial; background: #15516dff; display: flex; justify-content: center; align-items: center; height: 120vh; }
        .container { background: #fff; padding: 20px; border-radius: 10px; width: 450px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        button { width: 100%; padding: 10px; margin: 10px 0; background: #007BFF; border: none; color: white; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
<div class="container">
    <h2>Remove Users</h2>
    <table>
        <tr>
            <th>Username</th>
            <th>Firstname</th>
            <th>Lastname</th>
            <th>Action</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['Username']); ?></td>
                    <td><?php echo htmlspecialchars($row['Firstname']); ?></td>
                    <td><?php echo htmlspecialchars($row['Lastname']); ?></td>
                    <td>
                        <a href="removeuser.php?delete_id=<?php echo $row['ID']; ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4">No users found</td></tr>
        <?php endif; ?>
    </table>

    <form method="post" onsubmit="return confirmClearAll();">
        <button type="submit" name="clear_all">Clear All Users</button>
    </form>

    <form action="welcome.php" method="get">
        <button type="submit">Back</button>
    </form>
</div>

<script>
function confirmClearAll() {
    return confirm("Are you sure? This will delete all users.\nWarning: This action cannot be reversed.");
}
</script>
</body>
</html>
