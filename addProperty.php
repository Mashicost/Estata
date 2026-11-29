<?php

include 'connectDatabase.php';

$address = $_POST['address'];
$value = $_POST['value'];
$specs = $_POST['specs'];
$status = $_POST['status'];

$sql = "INSERT INTO property_listings (address, property_value, specs, status)
VALUES ('$address', '$value', '$specs', '$status')";

$conn->query($sql);

header("Location: index.php");
exit();

?>