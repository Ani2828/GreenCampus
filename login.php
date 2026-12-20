
<?php
session_start();

require_once "config/database.php";

if (isset($_SESSION["admin_id"])) {
    header("Location: solar_dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT id, username, password FROM admins WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin && password_verify($password, $admin["password"])) {

        session_regenerate_id(true);

        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_username"] = $admin["username"];

        header("Location: solar_dashboard.php");
        exit;

    } else {
        $error = "Invalid username or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>GreenCampus Admin Login</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: Arial, sans-serif;
    background: #e9efe8;
}

.login-card {
    width: 360px;
    max-width: calc(100% - 32px);
    background: white;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 8px 30px #00000010;
}

h2 {
    color: #176b45;
    text-align: center;
}

.subtitle {
    text-align: center;
    color: #829087;
    font-size: 13px;
    margin-bottom: 28px;
}

label {
    display: block;
    margin: 15px 0 7px;
    font-size: 13px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #dce5dc;
    border-radius: 8px;
    outline-color: #176b45;
}

button {
    width: 100%;
    margin-top: 23px;
    padding: 14px;
    border: none;
    border-radius: 8px;
    background: #176b45;
    color: white;
    font-weight: bold;
    cursor: pointer;
}

.error {
    background: #fff0ef;
    color: #b42318;
    padding: 12px;
    border-radius: 7px;
    font-size: 13px;
}
</style>
</head>

<body>

<div class="login-card">

    <h2>🌱 GreenCampus</h2>

    <p class="subtitle">
        Smart Campus Energy Management<br>
        Administrator Login
    </p>

    <?php if ($error): ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Username</label>

        <input
            type="text"
            name="username"
            required
            autocomplete="username"
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
            autocomplete="current-password"
        >

        <button type="submit">
            Login to Dashboard
        </button>

    </form>

</div>

</body>
</html>
