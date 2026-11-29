<?php

include 'connectDatabase.php';

$result = $conn->query("SELECT * FROM lead_buyers");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>