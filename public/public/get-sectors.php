<?php
header('Content-Type: application/json');

$host = "127.0.0.1";
$user = "root"; // change if needed
$pass = "";
$db   = "dalbert"; // ✅ your database name

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(["error" => "DB connection failed"]));
}

$districtId = isset($_GET['district_id']) ? intval($_GET['district_id']) : 0;
$result = $conn->query("SELECT id, name FROM sectors WHERE district_id = $districtId ORDER BY name");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
