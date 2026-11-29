<?php
include("connectDatabase.php");

header('Content-Type: application/json');

$tab = $_POST['tab'] ?? '';
$id  = intval($_POST['id'] ?? 0);

if (!$id) {
    echo json_encode(["error" => "Invalid ID"]);
    exit;
}

$tableMap = [
    "showings"   => "sched_viewings",
    "offers"     => "offers",
    "leads"      => "lead_buyers",
    "properties" => "property_listings"
];

if (!isset($tableMap[$tab])) {
    echo json_encode(["error" => "Unknown tab"]);
    exit;
}

$table = $tableMap[$tab];
$query = "DELETE FROM `$table` WHERE id = $id";

if (mysqli_query($conn, $query)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["error" => mysqli_error($conn)]);
}
?>