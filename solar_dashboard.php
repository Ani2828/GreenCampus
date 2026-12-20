<?php
require_once "auth.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>GreenCampus | Solar Management</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #e9ede6;
    color: #28352d;
}

.app {
    display: flex;
    min-height: 100vh;
    padding: 18px;
    gap: 18px;
}

.sidebar {
    width: 68px;
    background: #202b28;
    border-radius: 18px;
    padding: 20px 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 24px;
}

.logo {
    color: #b7d58d;
    font-size: 25px;
    margin-bottom: 10px;
}

.nav {
    display: flex;
    flex-direction: column;
    gap: 16px;
    width: 100%;
}

.nav a {
    text-align: center;
    color: #c5d0c9;
    text-decoration: none;
    font-size: 20px;
    padding: 12px 5px;
    border-radius: 9px;
}

.nav a:hover,
.nav a.active {
    background: #43534a;
    color: #c9ed9f;
}

.main {
    flex: 1;
    min-width: 0;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
    flex-wrap: wrap;
    gap: 12px;
}

.search {
    padding: 11px 16px;
    border: none;
    border-radius: 25px;
    background: white;
    width: 220px;
}

.profile {
    background: white;
    padding: 11px 18px;
    border-radius: 25px;
    font-size: 13px;
}

.hero {
    background: #cbd5c9;
    border-radius: 18px;
    padding: 28px;
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    align-items: center;
    gap: 20px;
    margin-bottom: 20px;
    min-height: 220px;
}

.hero h1 {
    font-size: 27px;
    line-height: 1.3;
    margin: 12px 0;
    color: #29372e;
}

.hero p {
    color: #56665b;
    font-size: 13px;
    line-height: 1.7;
}

.hero-art {
    text-align: center;
    font-size: 75px;
    padding: 15px;
}

.hero-art small {
    display: block;
    font-size: 13px;
    color: #536358;
}

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 20px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 3px 12px #26352b08;
    min-width: 0;
}

.card-title {
    color: #718078;
    font-size: 12px;
    margin-bottom: 12px;
}

.card h2 {
    color: #314a38;
    font-size: 25px;
}

.card small {
    display: block;
    margin-top: 8px;
    color: #8a978e;
    font-size: 11px;
}

.middle {
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 16px;
    margin-bottom: 18px;
}

h3 {
    font-size: 16px;
    margin-bottom: 20px;
    color: #35473b;
}

.chart-box {
    height: 260px;
    position: relative;
}

.notifications {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.notice {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    font-size: 12px;
    line-height: 1.6;
    border-bottom: 1px solid #edf0ed;
    padding-bottom: 12px;
}

.notice-icon {
    background: #f0f4eb;
    border-radius: 8px;
    padding: 9px;
    font-size: 16px;
}

.notice strong {
    display: block;
    color: #36473b;
}

.notice span {
    color: #89948c;
}

.bottom {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.power-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
}

.power-item {
    background: #f2f6f0;
    padding: 16px;
    border-radius: 10px;
}

.power-item strong {
    display: block;
    color: #176b45;
    font-size: 19px;
    margin-bottom: 5px;
}

.power-item small {
    color: #718078;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 350px;
    font-size: 12px;
}

th, td {
    padding: 12px 8px;
    border-bottom: 1px solid #edf0ed;
    text-align: left;
}

th {
    color: #718078;
}

.green {
    color: #176b45;
    font-weight: bold;
}

.error {
    color: #b42318;
    background: #fff0ef;
    padding: 12px;
    border-radius: 8px;
    margin: 12px 0;
}

footer {
    text-align: center;
    color: #89948c;
    font-size: 11px;
    padding: 22px;
}

@media(max-width: 950px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .middle {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    .app {
        padding: 8px;
        gap: 8px;
    }

    .sidebar {
        width: 48px;
        padding: 12px 5px;
    }

    .hero {
        grid-template-columns: 1fr;
        padding: 20px;
    }

    .hero-art {
        font-size: 55px;
    }

    .stats {
        gap: 8px;
    }

    .card {
        padding: 14px;
    }

    .card h2 {
        font-size: 20px;
    }

    .bottom {
        grid-template-columns: 1fr;
    }

    .search {
        width: 145px;
    }
}
</style>
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">🌱</div>

        <nav class="nav">

            <a class="active" href="solar_dashboard.php" title="Dashboard">▦</a>

            <a href="index.php" title="Energy Overview">◉</a>

            <a href="manage_energy.php" title="Manage Energy">▤</a>

            <a href="api/renewable_energy.php" title="Renewable Energy API">☀</a>

            <a href="logout.php"><span>🚪</span>Logout</a>

        </nav>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="main">

        <div class="topbar">

            <div>
                <strong>GreenCampus</strong>
                <p style="font-size:11px;color:#78867d;margin-top:5px;">
                    Smart Energy Management
                </p>
            </div>

            <input class="search"
                   type="search"
                   id="searchInput"
                   placeholder="Search buildings...">

            <div class="profile">🌿 Campus Admin</div>

        </div>

        <!-- HERO -->

        <section class="hero">

            <div>

                <small>☀ SOLAR MONITORING</small>

                <h1>SOLAR PANEL<br>MANAGEMENT</h1>

                <p>
                    Monitor energy production, consumption
                    and renewable energy performance
                    across your campus.
                </p>

                <p id="apiStatus" style="margin-top:12px;">
                    Connecting to energy database...
                </p>

            </div>

            <div class="hero-art">
                ☀️
                <div>🏡 🌳</div>
                <small>Clean Energy. Green Future.</small>
            </div>

        </section>

        <!-- STATISTICS -->

        <section class="stats">

            <div class="card">
                <p class="card-title">⚡ Total Energy Consumption</p>
                <h2 id="consumption">--</h2>
                <small>Campus electricity usage (kWh)</small>
            </div>

            <div class="card">
                <p class="card-title">☀️ Solar Energy Generated</p>
                <h2 id="solar">--</h2>
                <small>Renewable electricity (kWh)</small>
            </div>

            <div class="card">
                <p class="card-title">🏢 Buildings Monitored</p>
                <h2 id="buildings">--</h2>
                <small>Unique campus buildings</small>
            </div>

            <div class="card">
                <p class="card-title">🌿 Solar Generation Ratio</p>
                <h2 id="percentage">--</h2>
                <small>Solar generation / consumption</small>
            </div>

        </section>

        <!-- CHART AND NOTIFICATIONS -->

        <section class="middle">

            <div class="card">

                <h3>Energy Production & Consumption</h3>

                <div class="chart-box">
                    <canvas id="solarChart"></canvas>
                </div>

            </div>

            <div class="card">

                <h3>Solar Panel Notifications</h3>

                <div class="notifications" id="notifications">

                    <div class="notice">
                        <div class="notice-icon">⏳</div>
                        <div>
                            <strong>Loading energy alerts</strong>
                            <span>Please wait...</span>
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <!-- BOTTOM SECTION -->

        <section class="bottom">

            <div class="card">

                <h3>Power Flow</h3>

                <div class="power-stats">

                    <div class="power-item">
                        <strong id="solarFlow">--</strong>
                        <small>Solar generation (kWh)</small>
                    </div>

                    <div class="power-item">
                        <strong id="gridFlow">--</strong>
                        <small>Consumption minus solar (kWh)</small>
                    </div>

                </div>

            </div>

            <div class="card">

                <h3>Building Energy Summary</h3>

                <div class="table-wrap">

                    <table>

                        <thead>
                            <tr>
                                <th>Building</th>
                                <th>Consumed</th>
                                <th>Solar</th>
                            </tr>
                        </thead>

                        <tbody id="buildingTable">

                            <tr>
                                <td colspan="3">Loading records...</td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

        <footer>
            GreenCampus © 2026 | Smart Campus Energy Conservation
        </footer>

    </main>

</div>

<script>

let solarChart = null;
let allBuildings = [];

// Fetch data from PHP API
async function loadEnergyData() {

    const status = document.getElementById("apiStatus");

    try {

        const response = await fetch(
            "api/renewable_energy.php"
        );

        if (!response.ok) {
            throw new Error("API request failed");
        }

        const data = await response.json();

        if (!data.success) {
            throw new Error("Unable to retrieve energy records");
        }

        const summary = data.summary;

        allBuildings = data.building_details;

        // Update dashboard statistics

        document.getElementById("consumption").textContent =
            Number(summary.total_consumption).toFixed(2);

        document.getElementById("solar").textContent =
            Number(summary.total_solar_generated).toFixed(2);

        document.getElementById("buildings").textContent =
            summary.total_buildings;

        document.getElementById("percentage").textContent =
            summary.renewable_percentage + "%";

        document.getElementById("solarFlow").textContent =
            Number(summary.total_solar_generated).toFixed(2);

        document.getElementById("gridFlow").textContent =
            Math.max(
                0,
                Number(summary.total_consumption) -
                Number(summary.total_solar_generated)
            ).toFixed(2);

        status.textContent = "● Connected to MySQL database";
        status.style.color = "#176b45";

        // Update table
        renderBuildingTable(allBuildings);

        // Update chart
        renderChart(allBuildings);

        // Update notifications
        renderNotifications(allBuildings);

    } catch (error) {

        status.textContent = "Connection failed";

        document.getElementById("notifications").innerHTML =
            '<div class="error">Unable to load energy data. Check your PHP API.</div>';

        console.error(error);
    }
}


// Render building records
function renderBuildingTable(records) {

    const table = document.getElementById("buildingTable");

    if (records.length === 0) {
        table.innerHTML =
            '<tr><td colspan="3">No energy records found.</td></tr>';
        return;
    }

    table.innerHTML = records.map(item => `
        <tr>
            <td>${escapeHTML(item.building_name)}</td>
            <td>${Number(item.energy_consumed).toFixed(2)}</td>
            <td class="green">${Number(item.solar_generated).toFixed(2)}</td>
        </tr>
    `).join("");
}


// Prevent HTML injection in building names
function escapeHTML(value) {

    return String(value).replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[character]);
}


// Render Chart.js chart
function renderChart(records) {

    const labels = records.map(item => item.building_name);

    const consumed = records.map(
        item => Number(item.energy_consumed)
    );

    const generated = records.map(
        item => Number(item.solar_generated)
    );

    const ctx = document.getElementById("solarChart");

    if (solarChart) {
        solarChart.destroy();
    }

    solarChart = new Chart(ctx, {

        type: "bar",

        data: {

            labels: labels,

            datasets: [

                {
                    label: "Energy Consumption",
                    data: consumed,
                    backgroundColor: "#8da99a",
                    borderRadius: 5
                },

                {
                    label: "Solar Generation",
                    data: generated,
                    backgroundColor: "#c5d58b",
                    borderRadius: 5
                }

            ]

        },

        options: {

            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: "bottom"
                }
            },

            scales: {
                y: {
                    beginAtZero: true
                }
            }

        }

    });

}


// Generate data-based notifications
function renderNotifications(records) {

    const container = document.getElementById("notifications");

    if (records.length === 0) {
        container.innerHTML = "<p>No energy records available.</p>";
        return;
    }

    const highest = records.reduce(
        (a, b) =>
            Number(a.energy_consumed) >
            Number(b.energy_consumed) ? a : b
    );

    const lowest = records.reduce(
        (a, b) =>
            Number(a.energy_consumed) <
            Number(b.energy_consumed) ? a : b
    );

    const alerts = [

        {
            icon: "⚡",
            title: "Highest energy consumption",
            detail: escapeHTML(highest.building_name) +
                " — " + Number(highest.energy_consumed).toFixed(2) + " kWh"
        },

        {
            icon: "☀️",
            title: "Solar generation recorded",
            detail: records.reduce(
                (sum, item) => sum + Number(item.solar_generated),
                0
            ).toFixed(2) + " kWh generated"
        },

        {
            icon: "🌿",
            title: "Lowest energy consumption",
            detail: escapeHTML(lowest.building_name) +
                " — " + Number(lowest.energy_consumed).toFixed(2) + " kWh"
        }

    ];

    container.innerHTML = alerts.map(alert => `
        <div class="notice">
            <div class="notice-icon">${alert.icon}</div>
            <div>
                <strong>${alert.title}</strong>
                <span>${alert.detail}</span>
            </div>
        </div>
    `).join("");

}


// Building search
document.getElementById("searchInput").addEventListener(
    "input",
    function() {

        const query = this.value.toLowerCase();

        const filtered = allBuildings.filter(item =>
            item.building_name.toLowerCase().includes(query)
        );

        renderBuildingTable(filtered);

    }
);


// Load dashboard
loadEnergyData();

</script>

</body>
</html>
