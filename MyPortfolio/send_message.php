<?php
require_once 'db_connect.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
header('Location: contact.php');
exit;
}


$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');


if ($name === '' || $email === '' || $message === '') {
header('Location: contact.php');
exit;
}


// Basic email validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
header('Location: contact.php');
exit;
}


// Insert into database using prepared statement
$stmt = $mysqli->prepare("INSERT INTO messages (`name`, `email`, `message`, `created_at`) VALUES (?, ?, ?, NOW())");
if (!$stmt) {
error_log("Prepare failed: " . $mysqli->error);
header('Location: contact.php');
exit;
}
$stmt->bind_param('sss', $name, $email, $message);
$ok = $stmt->execute();
$stmt->close();


if ($ok) {
// redirect with success flag
header('Location: contact.php?success=1');
exit;
} else {
error_log("Execute failed: " . $mysqli->error);
header('Location: contact.php');
exit;
}