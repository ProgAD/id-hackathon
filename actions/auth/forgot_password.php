<?php
header('Content-Type: application/json');

require '../../config/db.php';
require '../../config/mail.php';

if (!isset($_POST['email']) || empty($_POST['email'])) {
    echo json_encode(["status" => "error", "message" => "Email is required"]);
    exit;
}

$email = trim($_POST['email']);


// Step 1: Check in admin table
$sql = "SELECT password FROM admin WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    sendPasswordMail($email, $row['password'], 'Admin');
    echo json_encode(["status" => "success", "message" => "Password sent to your email"]);
    exit;
}
$stmt->close();

// Step 2: Check in participants (role=leader)
// Step 2: Check in participants (role=leader)
$sql = "SELECT p.name, t.password 
        FROM participants p
        INNER JOIN teams t ON p.team_id = t.id
        WHERE p.email = ? AND p.role = 'leader'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($name, $password);
    $stmt->fetch();

    sendPasswordMail($email, $password, $name);
    echo json_encode(["status" => "success", "message" => "Password sent to your email"]);
    exit;
}
$stmt->close();


echo json_encode(["status" => "error", "message" => "Email not found or not allowed"]);
exit;

/**
 * Function to send password email
 */
function sendPasswordMail($toEmail, $password, $name = "") {
    $mail = getMailer();
    $mail->addAddress($toEmail, $name ?: "User");

    $mail->Subject = "Your Hackathon Account Password";
    $mail->Body    = "<p>Hello <b>{$name}</b>,</p>
                      <p>Your password is: <b>{$password}</b></p>
                      <p>Keep it safe.</p>";
    $mail->AltBody = "Hello {$name}, Your password is: {$password}";

    $mail->send();
}
?>
