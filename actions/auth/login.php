<?php
session_start();
require_once '../../config/db.php'; // adjust path if needed

// Ensure it's POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../index.html");
    exit();
}

// Take form inputs
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if (empty($email) || empty($password)) {
    header("Location: ../../login.html?error=empty");
    exit();
}

// ----------- Step 1: Check in Admin table -----------
$sql = "SELECT id, email, password, role FROM admin WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($admin = $result->fetch_assoc()) {
    // Email found in admin table
    if ($password === $admin['password']) {
        $_SESSION['id'] = $admin['id'];
        $_SESSION['email'] = $admin['email'];
        $_SESSION['role'] = "admin";

        header("Location: ../../admin/dashboard.php");
        exit();
    } else {
        header("Location: ../../login.html?error=wrongpass");
        exit();
    }
}

// ----------- Step 2: Check in Participants table -----------
$sql = "SELECT id, team_id, name, email, role FROM participants WHERE email = ? and role = 'leader'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($participant = $result->fetch_assoc()) {
    // Only leaders can login
    if ($participant['role'] !== 'leader') {
        header("Location: ../../login.html?error=notleader");
        exit();
    }

    $teamId = $participant['team_id'];
    // Get all team data
    $sql = "SELECT * FROM teams WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $teamId);
    $stmt->execute();
    $teamResult = $stmt->get_result();

    if ($team = $teamResult->fetch_assoc()) {
        if ($password === $team['password']) {
            $_SESSION['id'] = $teamId;
            $_SESSION['teamName'] = $team['name'];
            $_SESSION['teamSize'] = $team['team_size'];
            $_SESSION['email'] = $participant['email'];
            $_SESSION['teamRound'] = $team['current_round'];
            $_SESSION['teamStatus'] = $team['status'];


            $_SESSION['role'] = "participant";

            header("Location: ../../participant/dashboard.php");
            exit();
        } else {
            header("Location: ../../login.html?error=wrongpass");
            exit();
        }
    }
}

// ----------- Step 3: No match found -----------
header("Location: ../../login.html?error=notfound");
exit();
