<?php

include 'connectDatabase.php';

$clientName = $_POST['clientName'];
$budget = $_POST['budget'];
$priority= $_POST['priority'];
$interest = $_POST['interest'];

$sql = "INSERT INTO lead_buyers (clientName, budget, priority, interest)
VALUES ('$clientName', '$budget', '$priority', '$interest')";

$conn->query($sql);

header("Location: index.php");
exit();

?>