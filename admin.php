<?php
// admin.php

// Turn off output buffering and error display for production
// For debugging, you can enable error display temporarily
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// Set JSON response header
header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Read raw POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
    exit;
}

// Required fields
$required = ['parent_name', 'child_name', 'parent_name2', 'signature', 'child_name2', 'parent_phone'];
foreach ($required as $field) {
    if (empty($data[$field])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => "Missing required field: $field"]);
        exit;
    }
}

// Database credentials — CHANGE THESE to your own
$host = 'localhost';
$dbname = 'student_portal';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Insert data into database
try {
    $stmt = $pdo->prepare("INSERT INTO consent_forms 
        (parent_name, child_name, parent_name2, signature, child_name2, address, parent_phone, emergency1, emergency2, submitted_at)
        VALUES (:parent_name, :child_name, :parent_name2, :signature, :child_name2, :address, :parent_phone, :emergency1, :emergency2, NOW())");

    $stmt->execute([
        ':parent_name' => $data['parent_name'],
        ':child_name' => $data['child_name'],
        ':parent_name2' => $data['parent_name2'],
        ':signature' => $data['signature'],
        ':child_name2' => $data['child_name2'],
        ':address' => $data['address'] ?? '',
        ':parent_phone' => $data['parent_phone'],
        ':emergency1' => $data['emergency1'] ?? '',
        ':emergency2' => $data['emergency2'] ?? '',
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save data']);
    exit;
}

// Prepare email notification
$to = 'admin@example.com'; // CHANGE to your admin email
$subject = 'New Parental Consent Form Submitted';
$message = "A new parental consent form has been submitted:\n\n" .
    "Parent/Guardian Name: " . $data['parent_name2'] . "\n" .
    "Child's Name: " . $data['child_name2'] . "\n" .
    "Address: " . ($data['address'] ?? '') . "\n" .
    "Parent Phone: " . $data['parent_phone'] . "\n" .
    "Emergency Contact 1: " . ($data['emergency1'] ?? '') . "\n" .
    "Emergency Contact 2: " . ($data['emergency2'] ?? '') . "\n" .
    "Signature: " . $data['signature'] . "\n" .
    "Submitted At: " . date('Y-m-d H:i:s') . "\n";

$headers = "From: no-reply@yourdomain.com\r\n" .
           "Reply-To: no-reply@yourdomain.com\r\n" .
           "X-Mailer: PHP/" . phpversion();

$mailSent = mail($to, $subject, $message, $headers);

if (!$mailSent) {
    // Email failed but data saved; still return success with warning
    echo json_encode(['success' => true, 'message' => 'Data saved but failed to send email']);
    exit;
}

// Success response
echo json_encode(['success' => true]);
exit;

// No closing PHP tag to avoid trailing whitespace