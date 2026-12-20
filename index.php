
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
<?php
require_once "config/database.php";

// Fetch energy readings from MySQL
$sql = "SELECT * FROM energy_readings ORDER BY reading_date DESC";
$result = $conn->query($sql);

$readings = [];
$totalEnergy = 0;
$totalSolar = 0;

while ($row = $result->fetch_assoc()) {
    $readings[] = $row;

    $totalEnergy += (float)$row['energy_consumed'];
    $totalSolar += (float)$row['solar_generated'];
}

$totalBuildings = count(array_unique(
    array_column($readings, 'building_name')
));

$solarPercentage = $totalEnergy > 0
    ? round(($totalSolar / $totalEnergy) * 100, 1)
    : 0;

// Find the building with highest consumption
$highestBuilding = null;

foreach ($readings as $reading) {
    if (
        $highestBuilding === null ||
        $reading['energy_consumed'] >
        $highestBuilding['energy_consumed']
    ) {
        $highestBuilding = $reading;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GreenCampus | Energy Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f7f3;
            color: #26352b;
        }

        header {
            background: #176b45;
            color: white;
            padding: 22px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        header h1 {
            font-size: 25px;
        }

        header p {
            margin-top: 5px;
            font-size: 13px;
            color: #d7eadf;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 30px auto;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            color: #176b45;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #718078;
        }

        .cards {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(210px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .card p {
            color: #718078;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .card h2 {
            font-size: 27px;
            color: #176b45;
        }

        .card small {
            display: block;
            margin-top: 8px;
            color: #89958d;
        }

        .section {
            background: white;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .section h3 {
            color: #176b45;
            margin-bottom: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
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

        .status {
            color: #176b45;
            background: #e5f4e9;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .recommendation {
            background: #eaf5ec;
            border-left: 5px solid #176b45;
            padding: 18px;
            border-radius: 8px;
            line-height: 1.7;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #718078;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            .container {
                width: 94%;
            }

            header h1 {
                font-size: 21px;
            }

            .section {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<header>
    <div>
        <h1>🌱 GreenCampus</h1>
        <p>Smart Campus Energy Monitoring System</p>
    </div>

    <div>Admin Dashboard</div>
</header>

<main class="container">

    <div class="welcome">
        <h2>Energy Overview</h2>
        <p>
            Monitor campus electricity usage and
            renewable energy generation.
        </p>
    </div>

    <!-- Dashboard statistics -->

    <div class="cards">

        <div class="card">
            <p>⚡ Total Energy Consumed</p>
            <h2>
                <?= number_format($totalEnergy, 2) ?>
            </h2>
            <small>kWh</small>
        </div>

        <div class="card">
            <p>☀️ Solar Energy Generated</p>
            <h2>
                <?= number_format($totalSolar, 2) ?>
            </h2>
            <small>kWh</small>
        </div>

        <div class="card">
            <p>🏢 Buildings Monitored</p>
            <h2><?= $totalBuildings ?></h2>
            <small>Campus buildings</small>
        </div>

        <div class="card">
            <p>🌿 Solar Generation Ratio</p>
            <h2><?= $solarPercentage ?>%</h2>
            <small>Solar generation / consumption</small>
        </div>

    </div>

    <!-- Energy chart -->

    <div class="section">
        <h3>Building-wise Energy Consumption</h3>

        <canvas id="energyChart"></canvas>
    </div>

    <!-- Energy records -->

    <div class="section">

        <h3>Campus Energy Records</h3>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>Building</th>
                        <th>Energy Consumed</th>
                        <th>Solar Generated</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($readings as $row): ?>

                    <tr>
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
                            <span class="status">Recorded</span>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php if (empty($readings)): ?>
                    <tr>
                        <td colspan="5">No energy records available.</td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>

        </div>
    </div>

    <!-- Recommendations -->

    <div class="section">

        <h3>🌿 Energy Conservation Recommendation</h3>

        <div class="recommendation">

            <?php if ($highestBuilding): ?>

                <strong>Attention:</strong>

                <?= htmlspecialchars($highestBuilding['building_name']) ?>
                currently has the highest recorded energy consumption
                among the available readings.

                Consider checking laboratory equipment,
                lighting and unused electrical appliances.

            <?php else: ?>

                Add energy records to receive conservation recommendations.

            <?php endif; ?>

            <br><br>

            <strong>Tip:</strong>
            Switch off lights, fans and computers when they
            are not being used.

        </div>

    </div>

</main>

<footer>
    GreenCampus © 2026 | Save Energy. Build a Greener Future. 🌱
</footer>

<script>

// PHP data passed safely to JavaScript
const buildings = <?= json_encode(
    array_column($readings, 'building_name'),
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const consumption = <?= json_encode(
    array_map(
        'floatval',
        array_column($readings, 'energy_consumed')
    )
) ?>;

const solar = <?= json_encode(
    array_map(
        'floatval',
        array_column($readings, 'solar_generated')
    )
) ?>;

// Create interactive chart
const ctx = document.getElementById('energyChart');

new Chart(ctx, {
    type: 'bar',

    data: {
        labels: buildings,

        datasets: [
            {
                label: 'Energy Consumed (kWh)',
                data: consumption,
                backgroundColor: '#176b45',
                borderRadius: 6
            },
            {
                label: 'Solar Generated (kWh)',
                data: solar,
                backgroundColor: '#e6b94f',
                borderRadius: 6
            }
        ]
    },

    options: {
        responsive: true,

        plugins: {
            legend: {
                position: 'bottom'
            }
        },

        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Energy (kWh)'
                }
            }
        }
    }
});

</script>

</body>
</html>


    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreenCampus | Smart Energy Management</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f0f7f1;
            text-align: center;
        }

        header {
            background: #176b45;
            color: white;
            padding: 25px;
        }

        .container {
            margin: 60px auto;
            padding: 35px;
            max-width: 600px;
            background: white;
            border-radius: 12px;
        }

        h2 {
            color: #176b45;
        }

        button {
            background: #176b45;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<header>
    <h1>🌱 GreenCampus</h1>
    <p>Smart Campus Energy Monitoring System</p>
</header>

<div class="container">

    <h2>Welcome to GreenCampus!</h2>

    <p>
        Monitor energy consumption,
        track renewable energy and
        build a greener campus.
    </p>

    <h3>Our Mission</h3>

    <p>
        Save Energy. Reduce Waste.
        Create a Sustainable Campus.
    </p>

    <button onclick="showMessage()">
        Explore GreenCampus
    </button>

</div>

<script>
    function showMessage() {
        alert("Welcome! Let's build a greener campus together.");
    }
</script>

</body>
</html>
