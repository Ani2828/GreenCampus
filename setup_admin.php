
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($username === "" || $password === "") {
        $message = "Please fill in all fields.";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } elseif (strlen($password) < 8) {
        $message = "Password must contain at least 8 characters.";
    } else {

        $check = $conn->prepare("SELECT id FROM admins LIMIT 1");
        $check->execute();
        $existing = $check->get_result();

        if ($existing->num_rows > 0) {
            $message = "An admin account already exists. Please use the login page.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO admins (username, password) VALUES (?, ?)"
            );

            $stmt->bind_param("ss", $username, $hash);

            if ($stmt->execute()) {
                $message = "Admin account created successfully! You can now log in.";
            } else {
                $message = "Unable to create account: " . $stmt->error;
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>GreenCampus Admin Setup</title>
</head>
<body>
    <h2>Create GreenCampus Admin Account</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Confirm Password:</label><br>
        <input type="password" name="confirm_password" required><br><br>

        <button type="submit">Create Admin Account</button>
    </form>
</body>
</html>
 