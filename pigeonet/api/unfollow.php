<?php
require_once("db.php");
session_start();

$follow_user_id = "";
$follows = [];

$stmt = $conn->prepare("SELECT follows FROM accounts WHERE username = ?");
$stmt->bind_param("s", $_SESSION["username"]);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $follows = unserialize($row["follows"]);
    if (!is_array($follows)) {
        // If $follows is not an array, initialize it as an empty array
        $follows = [];
    }
}
$stmt->close();

$stmt = $conn->prepare("SELECT id FROM accounts WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $follow_user_id = $row["id"];
}
$stmt->close();

if (in_array($follow_user_id, $follows)) {
    // Remove $follow_user_id from $follows array
    $follows = array_diff($follows, [$follow_user_id]);
    $new_follow_array = serialize($follows);

    $stmt = $conn->prepare("UPDATE accounts SET follows = ? WHERE username = ?");
    $stmt->bind_param("ss", $new_follow_array, $_SESSION["username"]);
    $stmt->execute();

    // Decrease the follower count in the user being unfollowed
    $stmt = $conn->prepare("UPDATE accounts SET follower_number = follower_number - 1 WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

echo '<script>window.location.replace("/'.$username.'");</script>';
?>