<?php
session_start();

$name   = $_POST['name'];
$matric = $_POST['matric'];
$phone  = $_POST['phone'];
$room   = $_POST['room'];

$hasError = false;

// Check empty fields
if (empty($name)) {
    $_SESSION['error_name'] = "Error: Please enter your name";
    $hasError = true;
}
if (empty($matric)) {
    $_SESSION['error_matric'] = "Error: Please enter your matric no";
    $hasError = true;
} else if (!preg_match("/^[a-zA-Z0-9]{12}$/", $matric)) {
    $_SESSION['error_matric'] = "Error: Matric No must be 12 alphanumeric characters";
    $hasError = true;
}
if (empty($phone)) {
    $_SESSION['error_phone'] = "Error: Please enter your phone number";
    $hasError = true;
}
if (empty($room)) {
    $_SESSION['error_room'] = "Error: Please select a room type.";
    $hasError = true;
}

// If valid, save into Session
if (!$hasError) {
    $_SESSION['name']   = $name;
    $_SESSION['matric'] = $matric;
    $_SESSION['phone']  = $phone;
    $_SESSION['room']   = $room;
}

// Go back to index.php
header("Location: index.php");
?>