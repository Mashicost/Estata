<?php

include 'connectDatabase.php';

$result = $conn->query("SELECT * FROM property_listings");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>