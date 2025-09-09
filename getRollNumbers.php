<?php
header('Content-Type: application/json');

// DB connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aac";

// Connect to database
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit();
}

// Get and sanitize inputs
$course = isset($_GET['course']) ? strtoupper(trim($_GET['course'])) : '';
$department = isset($_GET['department']) ? strtoupper(trim($_GET['department'])) : '';
$joiningYear = isset($_GET['joiningYear']) ? trim($_GET['joiningYear']) : '';
$year = isset($_GET['year']) ? trim($_GET['year']) : '';

// Validate inputs
if (empty($course) || empty($department) || empty($joiningYear) || empty($year)) {
    http_response_code(400);
    echo json_encode(["error" => "Missing required parameters"]);
    exit();
}

// Extract last 2 digits of joining year for comparison (e.g. 2023 -> 23)
$joiningYearShort = substr($joiningYear, -2);

// Step 1: Get all registered roll numbers
$registeredRolls = [];
$resultRegistered = $conn->query("SELECT rollno FROM students");
if ($resultRegistered && $resultRegistered->num_rows > 0) {
    while ($row = $resultRegistered->fetch_assoc()) {
        $registeredRolls[] = strtoupper($row['rollno']);
    }
}

// Step 2: Get all roll numbers from roll table
$resultRolls = $conn->query("SELECT rollno FROM roll");
$availableRolls = [];

if ($resultRolls && $resultRolls->num_rows > 0) {
    while ($row = $resultRolls->fetch_assoc()) {
        $rollno = strtoupper($row['rollno']);
        $rollJoiningYear = substr($rollno, 0, 2);
        $rollDept = substr($rollno, 2, strlen($department));

        // Check if roll matches criteria and is not already registered
        if ($rollJoiningYear === $joiningYearShort && $rollDept === $department && !in_array($rollno, $registeredRolls)) {
            $availableRolls[] = ["roll_number" => $rollno];
        }
    }
} else {
    echo json_encode(["error" => "No roll numbers found"]);
    exit();
}

// Return JSON response
echo json_encode($availableRolls);
$conn->close();
?>
