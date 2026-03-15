<?php

function check_notification(){
    require_once("db.php");
    $stmt = $conn->prepare("SELECT id, sender, receiver, post_id, calendar FROM notifications WHERE receiver = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("s", $_SESSION["username"]);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        return '<ellipse style="fill: rgb(228, 53, 53); stroke: rgb(228, 53, 53);" cx="12" cy="3" rx="2" ry="2"></ellipse>';
    }
    
    
    $stmt->close();
    $conn->close();
}










?>