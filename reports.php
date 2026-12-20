<?php
require_once "auth.php";
require_once "config/database.php";


// 1. Overall energy summary
$summaryQuery = "
    SELECT
        COUNT(DISTINCT building_name) AS total_buildings,
        COALESCE(SUM(energy_consumed), 0) AS total_consumption,
        COALESCE(SUM(solar_generated), 0) AS total_solar,
        COUNT(*) AS total_readings
    FROM energy_readings
";

$summary = $conn->query($summaryQuery)->fetch_assoc();

$totalConsumption = (float)$summary["total_consumption"];
$totalSolar = (float)$summary["total_solar"];

$renewablePercentage = $totalConsumption > 0
    ? round(($totalSolar / $totalConsumption) * 100, 2)
    : 0;

// 2. Monthly reports
$monthlyQuery = "
    SELECT
        DATE_FORMAT(reading_date, '%Y-%m') AS month_key,
        DATE_FORMAT(reading_date, '%b %Y') AS month_name,
        SUM(energy_consumed) AS consumption,
        SUM(solar_generated) AS solar
    FROM energy_readings
    GROUP BY month_key, month_name
    ORDER BY month_key ASC
";

$monthlyResult = $conn->query($monthlyQuery);
$monthlyData = [];

while ($row = $monthlyResult->fetch_assoc()) {
    $monthlyData[] = $row;
}

// 3. Building-wise reports
$buildingQuery = "
    SELECT
        building_name,
        SUM(energy_consumed) AS consumption,
        SUM(solar_generated) AS solar
    FROM energy_readings
    GROUP BY building_name
    ORDER BY consumption DESC
";

$buildingResult = $conn->query($buildingQuery);
$buildingData = [];

while ($row = $buildingResult->fetch_assoc()) {
    $buildingData[] = $row;
}

// 4. Generate recommendations from actual readings
$recommendations = [];

if (!empty($buildingData)) {

    $highest = $buildingData[0];

    $lowest = end($buildingData);

    $recommendations[] =
        "Review the energy usage of " .
        $highest["building_name"] .
        ", which has the highest recorded consumption of " .
        number_format((float)$highest["consumption"], 2) .
        " kWh.";

    $recommendations[] =
        "Compare the energy practices of " .
        $lowest["building_name"] .
        ", which has the lowest recorded consumption, with other buildings.";

    if ($renewablePercentage < 30) {
        $recommendations[] =
            "Explore opportunities to increase solar generation and reduce dependence on conventional electricity.";
    } else {
        $recommendations[] =
            "Continue monitoring solar generation and identify opportunities to improve renewable energy contribution.";
    }
} else {
    $recommendations[] =
        "Add energy readings to generate meaningful conservation recommendations.";
}

// 5. Prepare chart data
$monthlyLabels = array_column($monthlyData, "month_name");
$monthlyConsumption = array_map(
    "floatval",
    array_column($monthlyData, "consumption")
);
$monthlySolar = array_map(
    "floatval",
    array_column($monthlyData, "solar")
);

$buildingLabels = array_column($buildingData, "building_name");
$buildingConsumption = array_map(
    "floatval",
    array_column($buildingData, "consumption")
);
$buildingSolar = array_map(
    "floatval",
    array_column($buildingData, "solar")
);

$reportDate = date("d M Y");
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>GreenCampus | Reports & Analytics</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background: #edf2ec;
    color: #2c3b30;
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

header h2 {
    margin-bottom: 5px;
}

header a {
    color: white;
    text-decoration: none;
    background: #ffffff25;
    padding: 11px 16px;
    border-radius: 7px;
}

.container {
    max-width: 1200px;
    width: 92%;
    margin: 30px auto;
}

.heading {
    margin-bottom: 25px;
}

.heading p {
    color: #78867c;
    margin-top: 8px;
    font-size: 14px;
}

.actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-bottom: 20px;
}

button {
    padding: 12px 18px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    font-weight: bold;
}

.download {
    background: #176b45;
    color: white;
}

.dashboard {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 20px;
}

.card {
    background: white;
    border-radius: 13px;
    padding: 22px;
    box-shadow: 0 3px 12px #00000008;
    margin-bottom: 18px;
}

.card p {
    font-size: 13px;
    color: #819087;
    margin-bottom: 12px;
}

.card h2 {
    color: #176b45;
    font-size: 25px;
}

.charts {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.chart-area {
    height: 280px;
    position: relative;
}

h3 {
    margin-bottom: 20px;
    color: #354a3b;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    text-align: left;
    padding: 14px;
    border-bottom: 1px solid #edf0ed;
    font-size: 13px;
}

th {
    background: #eff5ef;
    color: #176b45;
}

.recommendation {
    background: #f1f7ef;
    border-left: 4px solid #5c9b62;
    padding: 14px;
    margin: 12px 0;
    border-radius: 5px;
    font-size: 14px;
    line-height: 1.6;
}

.report-meta {
    color: #78867c;
    font-size: 12px;
    margin-bottom: 20px;
}

footer {
    text-align: center;
    padding: 25px;
    color: #849087;
    font-size: 12px;
}

@media(max-width: 850px) {
    .dashboard {
        grid-template-columns: repeat(2, 1fr);
    }

    .charts {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 500px) {
    .dashboard {
        grid-template-columns: 1fr;
    }

    .card {
        padding: 16px;
    }

    .actions {
        justify-content: flex-start;
    }

    table {
        min-width: 550px;
    }
}

@media print {

    body {
        background: white;
    }

    header {
        background: white;
        color: #176b45;
        border-bottom: 2px solid #176b45;
    }

    header a, .actions {
        display: none !important;
    }

    .container {
        width: 100%;
        margin: 15px auto;
    }

    .card {
        box-shadow: none;
        border: 1px solid #ddd;
        break-inside: avoid;
    }

    .charts {
        grid-template-columns: 1fr 1fr;
    }

    footer {
        color: #555;
    }
}

</style>
</head>

<body>


<header>

    <div>
        <h2>🌱 GreenCampus</h2>
        <p>Reports & Analytics</p>
    </div>

    <nav style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="solar_dashboard.php">📊 Dashboard</a>
        <a href="manage_energy.php">⚡ Manage Energy</a>
        <a href="reports.php">📈 Reports</a>
        <a href="logout.php">🚪 Logout</a>
    </nav>

</header>


<main class="container">

    <section class="heading">

        <h1>Energy Reports & Analytics</h1>

        <p>
            Monitor campus energy usage, renewable generation
            and energy conservation performance.
        </p>

    </section>

    <div class="actions">

        <button class="download" onclick="window.print()">
            ↓ Download PDF Report
        </button>

    </div>

    <div id="reportContent">

        <p class="report-meta">
            Report generated on: <?= htmlspecialchars($reportDate) ?>
        </p>

        <!-- OVERALL STATISTICS -->

        <section class="dashboard">

            <div class="card">
                <p>Total Energy Consumption</p>
                <h2><?= number_format($totalConsumption, 2) ?></h2>
                <small>kWh</small>
            </div>

            <div class="card">
                <p>Total Solar Generation</p>
                <h2><?= number_format($totalSolar, 2) ?></h2>
                <small>kWh</small>
            </div>

            <div class="card">
                <p>Buildings Monitored</p>
                <h2><?= (int)$summary["total_buildings"] ?></h2>
                <small>Buildings</small>
            </div>

            <div class="card">
                <p>Renewable Contribution</p>
                <h2><?= $renewablePercentage ?>%</h2>
                <small>Solar / Consumption</small>
            </div>

        </section>

        <!-- CHARTS -->

        <section class="charts">

            <div class="card">

                <h3>Monthly Energy Analysis</h3>

                <div class="chart-area">
                    <canvas id="monthlyChart"></canvas>
                </div>

            </div>

            <div class="card">

                <h3>Building-wise Energy Consumption</h3>

                <div class="chart-area">
                    <canvas id="buildingChart"></canvas>
                </div>

            </div>

        </section>

        <!-- BUILDING REPORT TABLE -->

        <section class="card">

            <h3>Building-wise Energy Report</h3>

            <div style="overflow-x:auto;">

                <table>

                    <thead>
                        <tr>
                            <th>Building Name</th>
                            <th>Consumption (kWh)</th>
                            <th>Solar Generation (kWh)</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($buildingData as $building): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($building["building_name"]) ?>
                            </td>

                            <td>
                                <?= number_format((float)$building["consumption"], 2) ?>
                            </td>

                            <td>
                                <?= number_format((float)$building["solar"], 2) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($buildingData)): ?>

                        <tr>
                            <td colspan="3">No energy readings available.</td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- RECOMMENDATIONS -->

        <section class="card">

            <h3>🌿 Energy Conservation Recommendations</h3>

            <?php foreach ($recommendations as $recommendation): ?>

                <div class="recommendation">
                    <?= htmlspecialchars($recommendation) ?>
                </div>

            <?php endforeach; ?>

            <p style="font-size:12px;color:#819087;margin-top:15px;">
                Recommendations are generated from recorded energy readings.
                They are suggestions, not measured equipment diagnostics.
            </p>

        </section>

        <p class="report-meta">
            GreenCampus – Smart Campus Energy Conservation System
        </p>

    </div>

</main>

<footer>
    GreenCampus © 2026 | Smart Campus Energy Conservation
</footer>

<script>

const monthlyLabels =
    <?= json_encode($monthlyLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

const monthlyConsumption =
    <?= json_encode($monthlyConsumption) ?>;

const monthlySolar =
    <?= json_encode($monthlySolar) ?>;

const buildingLabels =
    <?= json_encode($buildingLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

const buildingConsumption =
    <?= json_encode($buildingConsumption) ?>;

const buildingSolar =
    <?= json_encode($buildingSolar) ?>;


// Monthly energy chart
new Chart(document.getElementById("monthlyChart"), {

    type: "bar",

    data: {

        labels: monthlyLabels,

        datasets: [

            {
                label: "Energy Consumption",
                data: monthlyConsumption,
                backgroundColor: "#8da99a",
                borderRadius: 5
            },

            {
                label: "Solar Generation",
                data: monthlySolar,
                backgroundColor: "#c5d58b",
                borderRadius: 5
            }

        ]

    },

    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }

});


// Building comparison chart
new Chart(document.getElementById("buildingChart"), {

    type: "bar",

    data: {

        labels: buildingLabels,

        datasets: [

            {
                label: "Consumption",
                data: buildingConsumption,
                backgroundColor: "#8da99a"
            },

            {
                label: "Solar Generation",
                data: buildingSolar,
                backgroundColor: "#c5d58b"
            }

        ]

    },

    options: {

        indexAxis: "y",

        responsive: true,

        maintainAspectRatio: false,

        scales: {
            x: {
                beginAtZero: true
            }
        }

    }

});

</script>

</body>
</html>
