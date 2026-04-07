<?php
header('Content-Type: application/json');

// Get the input JSON data
$inputData = json_decode(file_get_contents('php://input'), true);

if (!isset($inputData['road_rules_score']) || !isset($inputData['traffic_rules_score'])) {
    echo json_encode(['error' => 'Missing score parameters']);
    exit;
}

// Data to send to Python API
$pythonApiUrl = 'http://127.0.0.1:5000/predict';
$jsonData = json_encode($inputData);

// Initialize cURL session
$ch = curl_init($pythonApiUrl);

// Set cURL options
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($jsonData)
]);

// Execute cURL request
$response = curl_exec($ch);

// Check for cURL errors
if (curl_errno($ch)) {
    echo json_encode(['error' => 'Curl error: ' . curl_error($ch)]);
} else {
    // Return the response from Python API directly
    echo $response;
}

// Close cURL session
curl_close($ch);
?>
