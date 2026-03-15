<?php
require_once("db.php");
session_start();

$_SESSION["logged"] = false;
session_destroy();
if (isset($_COOKIE['id'])) {
    unset($_COOKIE['id']);
    setcookie("id", "", time()-3600); 
}
if (isset($_COOKIE['logged'])) {
    unset($_COOKIE['logged']); 
    setcookie("logged", "", time()-3600); 
}
$token = "";

$stmt = $conn->prepare("UPDATE accounts SET login_token = ? WHERE id=?");
$stmt->bind_param("ss", $token, $_SESSION['id']);
$stmt->execute();
$stmt->close();
$conn->close();

header("location: /login");
exit();
?>