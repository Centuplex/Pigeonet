<?php

function do_post($_text){
    session_start();
    require_once("db.php");
    require_once("pigeonet/api/the-algo.php");

    $text = htmlspecialchars($_text);
    $author = $_SESSION["id"];
    $time = date('Y-m-d H:i:s');
    
    $score = the_algo($author, $text, $_SESSION["ispremium"]);


    $stmt = $conn->prepare("INSERT INTO posts (ispremium, text, author, score, calendar) VALUES (?, ?, ?, ?, ?)");

    $stmt->bind_param("sssss", $_SESSION["ispremium"], $text, $author, $score, $time);
    $stmt->execute();
    $stmt->close();

    $stmt = $conn->prepare("UPDATE accounts SET post_number = post_number + 1 WHERE username = ?");
    $stmt->bind_param("s", $_SESSION["username"]);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    echo '<script>window.location.replace("/board");</script>';

    exit();
    
}




?>