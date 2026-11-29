<?php
include("connectDatabase.php");

header('Content-Type: application/json');

session_start();

$tab = $_POST['tab'] ?? '';

if ($tab === "properties") {

    // Check if an agent session exists
    if (!isset($_SESSION['userId']) || $_SESSION['role'] !== 'agent') {
        // TEMP DEBUG — remove once the real cause is confirmed
        echo json_encode([
            "success" => false,
            "error" => "Unauthorized operation permissions.",
            "debug_session" => $_SESSION
        ]);
        exit;
    }
    
    $agentID    = intval($_SESSION['userId']); // Extract logged-in agent ID
    $address    = $conn->real_escape_string(trim($_POST['address']    ?? ''));
    $location   = $conn->real_escape_string(trim($_POST['location']   ?? ''));
    $price      = floatval($_POST['price']      ?? 0);
    $dimensions = $conn->real_escape_string(trim($_POST['dimensions'] ?? ''));
    $specs      = $conn->real_escape_string(trim($_POST['specs']      ?? ''));
    $status     = $conn->real_escape_string(trim($_POST['status']     ?? ''));

    $photoPaths = [];
    if (!empty($_FILES['photos']['name'][0])) {
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        foreach ($_FILES['photos']['tmp_name'] as $i => $tmpName) {
            if ($_FILES['photos']['error'][$i] !== UPLOAD_ERR_OK) continue;

            $ext     = pathinfo($_FILES['photos']['name'][$i], PATHINFO_EXTENSION);
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (!in_array(strtolower($ext), $allowed)) continue;

            $filename = uniqid("prop_") . "." . $ext;
            $target   = $uploadDir . $filename;

            if (move_uploaded_file($tmpName, $target)) {
                $photoPaths[] = $target;
            }
        }
    }

    $imgJson = $conn->real_escape_string(json_encode($photoPaths));

    $q = "INSERT INTO property_listings (address, location, price, dimensions, specs, status, photos, agentID)
          VALUES ('$address', '$location', $price, '$dimensions', '$specs', '$status', '$imgJson', $agentID)";

    $ok = $conn->query($q);

    echo json_encode($ok ? ["success" => true] : ["success" => false, "error" => $conn->error]);
    exit;
}

if ($tab === "showings") {

    if (!isset($_SESSION['userId']) || $_SESSION['role'] !== 'agent') {
        echo json_encode(["success" => false, "error" => "Unauthorized operation permissions."]);
        exit;
    }

    $agentID    = intval($_SESSION['userId']);
    $propertyID = intval($_POST['property'] ?? 0);
    $leadID     = intval($_POST['lead']     ?? 0);
    $datetime   = $conn->real_escape_string(trim($_POST['datetime'] ?? ''));
    $status     = $conn->real_escape_string(trim($_POST['status']   ?? ''));
$check = mysqli_query($conn,"
    SELECT *
    FROM sched_viewings
    WHERE propertyID='$propertyID'
    AND datetime BETWEEN 
        DATE_SUB('$datetime', INTERVAL 1 HOUR)
        AND DATE_ADD('$datetime', INTERVAL 1 HOUR)
");


if(mysqli_num_rows($check) > 0){

    echo json_encode([
        "success"=>false,
        "error"=>"This property already has a viewing scheduled at this time."
    ]);

    exit;
}

    $q = "INSERT INTO sched_viewings
          (propertyID, leadID, agentID, datetime, status)
          VALUES
          ($propertyID, $leadID, $agentID, '$datetime', '$status')";

    echo json_encode($conn->query($q)
        ? ["success" => true]
        : ["success" => false, "error" => $conn->error]);
    exit;
}


if ($tab === "offers") {
    $propertyID = intval($_POST['property'] ?? 0);
    $leadID     = intval($_POST['lead']     ?? 0);
    $amount     = floatval($_POST['amount'] ?? 0);
    $status     = $conn->real_escape_string(trim($_POST['status'] ?? ''));
    $note       = $conn->real_escape_string(trim($_POST['note']   ?? ''));

    $q = "INSERT INTO offers (propertyID, leadID, amount, status, note)
          VALUES ($propertyID, $leadID, $amount, '$status', '$note')";

    echo json_encode($conn->query($q)
        ? ["success" => true]
        : ["success" => false, "error" => $conn->error]);
    exit;
}

if ($tab === "buyerOffer") {

    $propertyID = intval($_POST['property']   ?? 0);
    $amount     = floatval($_POST['amount']   ?? 0);
    $note       = $conn->real_escape_string(trim($_POST['note']       ?? ''));
    $buyerName  = $conn->real_escape_string(trim($_POST['buyerName']  ?? ''));
    $buyerEmail = $conn->real_escape_string(trim($_POST['buyerEmail'] ?? ''));

    if (!$propertyID || $amount <= 0 || $buyerEmail === '') {
        echo json_encode(["success" => false, "error" => "Missing required fields"]);
        exit;
    }

    // Confirm the property exists and is still available
    $propRes = $conn->query("SELECT status FROM property_listings WHERE id = $propertyID LIMIT 1");
    if (!$propRes || $propRes->num_rows === 0) {
        echo json_encode(["success" => false, "error" => "Property not found"]);
        exit;
    }
    $propStatus = $propRes->fetch_assoc()['status'];
    if ($propStatus !== 'Available') {
        echo json_encode(["success" => false, "error" => "Property is $propStatus"]);
        exit;
    }

    // Find existing lead by contact (email), or create one
    $leadRes = $conn->query("SELECT id FROM lead_buyers WHERE contact = '$buyerEmail' LIMIT 1");
    if ($leadRes && $leadRes->num_rows > 0) {
        $leadID = (int)$leadRes->fetch_assoc()['id'];
    } else {
        $created = $conn->query("INSERT INTO lead_buyers (name, contact, budget, interest, neighborhood, priority)
                                  VALUES ('$buyerName', '$buyerEmail', 0, '', '', '')");
        if (!$created) {
            echo json_encode(["success" => false, "error" => $conn->error]);
            exit;
        }
        $leadID = $conn->insert_id;
    }

    $ok = $conn->query("INSERT INTO offers (propertyID, leadID, amount, status)
                         VALUES ($propertyID, $leadID, $amount, 'Received')");

    echo json_encode($ok ? ["success" => true] : ["success" => false, "error" => $conn->error]);
    exit;
}

if ($tab === "agents") {

    $name      = $conn->real_escape_string(trim($_POST['name']      ?? ''));
    $licenseNo = $conn->real_escape_string(trim($_POST['licenseNo'] ?? ''));
    $contact   = $conn->real_escape_string(trim($_POST['contact']   ?? ''));
    $email     = $conn->real_escape_string(trim($_POST['email']     ?? ''));
    $assigned  = intval($_POST['assigned'] ?? 0);
    $closed    = intval($_POST['closed']   ?? 0);
    $status    = $conn->real_escape_string(trim($_POST['status']    ?? ''));

    $q = "INSERT INTO agents
          (name, licenseNo, contact, email, assignedProperties, closedDeals, status)
          VALUES
          ('$name', '$licenseNo', '$contact', '$email', $assigned, $closed, '$status')";

    echo json_encode($conn->query($q)
        ? ["success" => true]
        : ["success" => false, "error" => $conn->error]);
    exit;
}

echo json_encode(["success" => false, "error" => "Invalid tab"]);