
<?php

require_once "../config/database.php";

header("Content-Type: application/json; charset=UTF-8");

// Get renewable energy information
$sql = "SELECT
            COUNT(DISTINCT building_name) AS total_buildings,
            COALESCE(SUM(energy_consumed), 0) AS total_consumption,
            COALESCE(SUM(solar_generated), 0) AS total_solar
        FROM energy_readings";

$result = $conn->query($sql);
$summary = $result->fetch_assoc();

// Get building-wise renewable energy records
$buildingQuery = "SELECT
                    building_name,
                    SUM(energy_consumed) AS energy_consumed,
                    SUM(solar_generated) AS solar_generated
                  FROM energy_readings
                  GROUP BY building_name";

$buildingResult = $conn->query($buildingQuery);

$buildings = [];

while ($row = $buildingResult->fetch_assoc()) {
    $buildings[] = $row;
}

// Calculate renewable energy percentage
$totalConsumption = (float)$summary["total_consumption"];
$totalSolar = (float)$summary["total_solar"];

$renewablePercentage = $totalConsumption > 0
    ? round(($totalSolar / $totalConsumption) * 100, 2)
    : 0;

// Prepare API response
$response = [
    "success" => true,
    "message" => "Renewable energy data retrieved successfully",

    "summary" => [
        "total_buildings" => (int)$summary["total_buildings"],
        "total_consumption" => $totalConsumption,
        "total_solar_generated" => $totalSolar,
        "renewable_percentage" => $renewablePercentage
    ],

    "building_details" => $buildings
];

// Return JSON response
echo json_encode(
    $response,
    JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE
);

$conn->close();

?>
