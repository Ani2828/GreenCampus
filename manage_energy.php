<?php
require_once "auth.php";
require_once "config/database.php";



$message = "";
$editRecord = null;

// DELETE operation
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["delete_id"])) {

    $id = (int)$_POST["delete_id"];

    $stmt = $conn->prepare(
        "DELETE FROM energy_readings WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_energy.php?status=deleted");
    exit;
}

// ADD operation
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["add_reading"])) {

    $building = trim($_POST["building_name"]);
    $energy = (float)$_POST["energy_consumed"];
    $solar = (float)$_POST["solar_generated"];
    $date = $_POST["reading_date"];

    if ($building === "" || $energy < 0 || $solar < 0) {
        $message = "Please enter valid energy details.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO energy_readings
            (building_name, energy_consumed,
            solar_generated, reading_date)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sdds", $building, $energy, $solar, $date
        );

        $stmt->execute();
        $stmt->close();

        header("Location: manage_energy.php?status=added");
        exit;
    }
}

// UPDATE operation
if ($_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["update_reading"])) {

    $id = (int)$_POST["id"];
    $building = trim($_POST["building_name"]);
    $energy = (float)$_POST["energy_consumed"];
    $solar = (float)$_POST["solar_generated"];
    $date = $_POST["reading_date"];

    if ($building === "" || $energy < 0 || $solar < 0) {
        $message = "Please enter valid energy details.";
    } else {
        $stmt = $conn->prepare(
            "UPDATE energy_readings
             SET building_name = ?,
                 energy_consumed = ?,
                 solar_generated = ?,
                 reading_date = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "sddsi",
            $building, $energy, $solar, $date, $id
        );

        $stmt->execute();
        $stmt->close();

        header("Location: manage_energy.php?status=updated");
        exit;
    }
}

// Load record for editing
if (isset($_GET["edit"])) {

    $id = (int)$_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM energy_readings WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $editRecord = $result->fetch_assoc();

    $stmt->close();
}

// Fetch all records
$result = $conn->query(
    "SELECT * FROM energy_readings ORDER BY reading_date DESC, id DESC"
);

$readings = [];

while ($row = $result->fetch_assoc()) {
    $readings[] = $row;
}

$statusMessages = [
    "added" => "Energy reading added successfully!",
    "updated" => "Energy reading updated successfully!",
    "deleted" => "Energy reading deleted successfully!"
];

if (isset($_GET["status"]) &&
    isset($statusMessages[$_GET["status"]])) {
    $message = $statusMessages[$_GET["status"]];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>GreenCampus | Energy Management</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f2f7f3;
    color: #26352b;
}

header {
    background: #176b45;
    color: white;
    padding: 22px 5%;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

header a {
    color: white;
    text-decoration: none;
    background: #ffffff25;
    padding: 10px 15px;
    border-radius: 6px;
}

.container {
    max-width: 1150px;
    width: 92%;
    margin: 30px auto;
}

h2, h3 {
    color: #176b45;
}

.panel {
    background: white;
    padding: 25px;
    margin-bottom: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px #00000008;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 18px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    font-size: 14px;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid #d5e2d8;
    border-radius: 6px;
}

button, .button {
    border: none;
    border-radius: 6px;
    padding: 11px 16px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    font-size: 14px;
}

.submit {
    background: #176b45;
    color: white;
    margin-top: 20px;
}

.edit {
    background: #e5f1e8;
    color: #176b45;
}

.delete {
    background: #fde8e8;
    color: #b42318;
}

.cancel {
    background: #eeeeee;
    color: #333;
    margin-top: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #e8eee9;
}

th {
    background: #edf6ef;
    color: #176b45;
}

.actions {
    display: flex;
    gap: 8px;
}

.message {
    background: #e4f5e8;
    color: #176b45;
    padding: 13px;
    margin-bottom: 20px;
    border-radius: 6px;
}

.table-wrapper {
    overflow-x: auto;
}

@media(max-width: 600px) {
    .panel {
        padding: 16px;
    }
}
</style>
</head>

<body>


<header>
    <div>
        <h2 style="color:white;margin:0;">🌱 GreenCampus</h2>
        <p>Energy Management System</p>
    </div>

    <nav style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="solar_dashboard.php">📊 Dashboard</a>
        <a href="manage_energy.php">⚡ Manage Energy</a>
        <a href="reports.php">📈 Reports</a>
        <a href="logout.php">🚪 Logout</a>
    </nav>
</header>


<main class="container">

    <h2>Energy Management</h2>
    <p>Add, update and manage campus electricity readings.</p>

    <?php if ($message): ?>
        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- ADD / EDIT FORM -->

    <section class="panel">

        <h3>
            <?= $editRecord ? "Edit Energy Reading" : "Add New Energy Reading" ?>
        </h3>

        <form method="POST" action="manage_energy.php">

            <?php if ($editRecord): ?>
                <input type="hidden" name="id"
                    value="<?= (int)$editRecord['id'] ?>">
            <?php endif; ?>

            <div class="form-grid">

                <div>
                    <label>Building Name</label>
                    <input
                        type="text"
                        name="building_name"
                        placeholder="Enter building name"
                        maxlength="100"
                        required
                        value="<?= htmlspecialchars($editRecord['building_name'] ?? '') ?>"
                    >
                </div>

                <div>
                    <label>Energy Consumed (kWh)</label>
                    <input
                        type="number"
                        name="energy_consumed"
                        min="0"
                        step="0.01"
                        required
                        value="<?= htmlspecialchars($editRecord['energy_consumed'] ?? '') ?>"
                    >
                </div>

                <div>
                    <label>Solar Generated (kWh)</label>
                    <input
                        type="number"
                        name="solar_generated"
                        min="0"
                        step="0.01"
                        required
                        value="<?= htmlspecialchars($editRecord['solar_generated'] ?? '0') ?>"
                    >
                </div>

                <div>
                    <label>Reading Date</label>
                    <input
                        type="date"
                        name="reading_date"
                        required
                        value="<?= htmlspecialchars($editRecord['reading_date'] ?? date('Y-m-d')) ?>"
                    >
                </div>

            </div>

            <?php if ($editRecord): ?>

                <button class="submit" name="update_reading">
                    Update Reading
                </button>

                <a href="manage_energy.php" class="button cancel">
                    Cancel
                </a>

            <?php else: ?>

                <button class="submit" name="add_reading">
                    + Add Energy Reading
                </button>

            <?php endif; ?>

        </form>

    </section>

    <!-- RECORDS TABLE -->

    <section class="panel">

        <h3>Campus Energy Records</h3>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Building</th>
                        <th>Consumed</th>
                        <th>Solar</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($readings as $row): ?>

                    <tr>

                        <td><?= (int)$row['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($row['building_name']) ?>
                        </td>

                        <td>
                            <?= number_format((float)$row['energy_consumed'], 2) ?> kWh
                        </td>

                        <td>
                            <?= number_format((float)$row['solar_generated'], 2) ?> kWh
                        </td>

                        <td>
                            <?= htmlspecialchars($row['reading_date']) ?>
                        </td>

                        <td>

                            <div class="actions">

                                <a class="button edit"
                                   href="manage_energy.php?edit=<?= (int)$row['id'] ?>">
                                    Edit
                                </a>

                                <form method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this reading?');">

                                    <input type="hidden"
                                           name="delete_id"
                                           value="<?= (int)$row['id'] ?>">

                                    <button class="delete">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($readings)): ?>
                    <tr>
                        <td colspan="6">No records available.</td>
                    </tr>
                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>
