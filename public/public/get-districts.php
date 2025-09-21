<?php
header('Content-Type: application/json');

$host = "127.0.0.1";
$user = "root"; // change if you set MySQL password
$pass = "";
$db   = "dalbert"; // ✅ your database name

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(["error" => "DB connection failed"]));
}

$provinceId = isset($_GET['province_id']) ? intval($_GET['province_id']) : 0;
$result = $conn->query("SELECT id, name FROM districts WHERE province_id = $provinceId ORDER BY name");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
