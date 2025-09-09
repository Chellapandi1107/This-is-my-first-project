<?php
// submitForm.php

// Database connection info
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aac";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect and sanitize POST data
$rollno = strtoupper(trim($_POST['rollNumber'] ?? ''));
$course = strtoupper(trim($_POST['course'] ?? ''));
$department = strtoupper(trim($_POST['department'] ?? ''));
$joiningYear = trim($_POST['joiningYear'] ?? '');
$yearOfStudy = intval($_POST['year'] ?? 0);

$aadhaar = trim($_POST['aadhaar'] ?? '');
$aadhaarName = trim($_POST['aadhaarName'] ?? '');
$umid = trim($_POST['umid'] ?? '');
$apaar = trim($_POST['apaar'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$dob = trim($_POST['dob'] ?? '');

// Basic validation: Check required fields
if (!$rollno || !$course || !$department || !$joiningYear || !$yearOfStudy ||
    !$aadhaar || !$aadhaarName || !$umid || !$apaar || !$mobile || !$dob) {
    die("Please fill all required fields.");
}

// Check if roll number already exists
$sqlCheck = "SELECT id FROM students WHERE rollno = ?";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bind_param("s", $rollno);
$stmtCheck->execute();
$stmtCheck->store_result();

if ($stmtCheck->num_rows > 0) {
    die("Error: Roll Number '$rollno' is already registered.");
}
$stmtCheck->close();

// Insert new student data safely using prepared statements
$sqlInsert = "INSERT INTO students (rollno, course, department, joiningYear, yearOfStudy, aadhaar, aadhaarName, umid, apaar, mobile, dob)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmtInsert = $conn->prepare($sqlInsert);
$stmtInsert->bind_param("ssssiisssss", $rollno, $course, $department, $joiningYear, $yearOfStudy, $aadhaar, $aadhaarName, $umid, $apaar, $mobile, $dob);

if ($stmtInsert->execute()) {
    echo "Registration successful for Roll Number: $rollno";
} else {
    echo "Error: " . $stmtInsert->error;
}

$stmtInsert->close();
$conn->close();
?>
