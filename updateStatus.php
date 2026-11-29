<?php
include("connectDatabase.php");
header("Content-Type: application/json");

$id     = $_POST['id']     ?? null;
$tab    = $_POST['tab']    ?? '';
$status = $_POST['status'] ?? '';

$tables = [
    'properties' => 'property_listings',
    'leads'      => 'lead_buyers',
    'offers'     => 'offers',
    'agents'     => 'agents',
    'showings'   => 'sched_viewings'
];

$table = $tables[$tab] ?? null;
if (!$table || !$id || !$status) {
    echo json_encode(["success" => false]);
    exit;
}

// Restrict which status values are accepted per tab, since some columns
// are strict ENUMs in the database (e.g. agents.status).
$allowedStatuses = [
    'agents' => ['pending', 'active', 'disabled'],
];
if (isset($allowedStatuses[$tab]) && !in_array($status, $allowedStatuses[$tab], true)) {
    echo json_encode(["success" => false, "error" => "Invalid status for this tab"]);
    exit;
}

// The agents table's primary key is agentID, not id.
$idColumn = ($tab === 'agents') ? 'agentID' : 'id';

$stmt = $conn->prepare("UPDATE $table SET status = ? WHERE $idColumn = ?");

if (!$stmt) {
    echo json_encode([
        "success" => false,
        "error" => "Prepare failed: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param("si", $status, $id);

if (!$stmt->execute()) {
    echo json_encode([
        "success" => false,
        "error" => "Execute failed: " . $stmt->error
    ]);
    exit;
}

echo json_encode([
    "success" => true,
    "affected" => $stmt->affected_rows
]);
?>