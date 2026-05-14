<?php
// ✅ Check if POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../index.html");
    exit();
}

require_once '../../config/db.php'; // use your db.php

// ✅ Collect form data
$teamName  = trim($_POST['teamName'] ?? '');
$teamSize  = (int)($_POST['teamSize'] ?? 0);
$problemId = (int)($_POST['problemStatement'] ?? 0);

$leaderName       = trim($_POST['leaderName'] ?? '');
$leaderEmail      = trim($_POST['leaderEmail'] ?? '');
$leaderPhone      = trim($_POST['leaderPhone'] ?? '');
$leaderCollege    = trim($_POST['leaderCollege'] ?? '');
$leaderYear       = (int)($_POST['leaderYear'] ?? 0);
$leaderDepartment = trim($_POST['leaderDepartment'] ?? '');
$leaderDepartmentOther = trim($_POST['leaderDepartmentOther'] ?? '');

$password        = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';

// ✅ Check password match
if ($password !== $confirmPassword) {
    die("Registration failed: Passwords do not match.");
}

// ✅ Save team (plain password)
$stmt = $conn->prepare("INSERT INTO teams (name, team_size, , problemId, password) VALUES (?, ?, ?)");
$stmt->bind_param("siis", $teamName, $teamSize, $problemId, $password);

if (!$stmt->execute()) {
    die("Registration failed: " . $stmt->error);
}
$teamId = $stmt->insert_id;
$stmt->close();

// ✅ Leader department handling
if ($leaderDepartment === "Other" && !empty($leaderDepartmentOther)) {
    $leaderDepartment = $leaderDepartmentOther;
}

// ✅ Insert Leader
$stmt = $conn->prepare("INSERT INTO participants 
    (team_id, name, email, phone, college, year, department, role) 
    VALUES (?, ?, ?, ?, ?, ?, ?, 'leader')");
$stmt->bind_param("issssis", $teamId, $leaderName, $leaderEmail, $leaderPhone, $leaderCollege, $leaderYear, $leaderDepartment);

if (!$stmt->execute()) {
    die("Registration failed: " . $stmt->error);
}
$stmt->close();

// ✅ Insert Members
for ($i = 2; $i <= $teamSize; $i++) {
    $name  = trim($_POST["member{$i}Name"] ?? '');
    $email = trim($_POST["member{$i}Email"] ?? '');
    $phone = trim($_POST["member{$i}Phone"] ?? '');
    $college = trim($_POST["member{$i}College"] ?? '');
    $year = (int)($_POST["member{$i}Year"] ?? 0);
    $department = trim($_POST["member{$i}Department"] ?? '');
    $departmentOther = trim($_POST["member{$i}DepartmentOther"] ?? '');

    if (empty($name) || empty($email)) {
        continue; // skip empty members
    }

    if ($department === "other" && !empty($departmentOther)) {
        $department = $departmentOther;
    }

    $stmt = $conn->prepare("INSERT INTO participants 
        (team_id, name, email, phone, college, year, department, role) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'member')");
    $stmt->bind_param("issssis", $teamId, $name, $email, $phone, $college, $year, $department);

    if (!$stmt->execute()) {
        die("Registration failed: " . $stmt->error);
    }
    $stmt->close();
}

// ✅ Redirect to login page after success
header("Location: ../../login.html");
exit();
