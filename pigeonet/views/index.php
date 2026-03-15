<?php
if (isset($_COOKIE["logged"])) {
    if ($_COOKIE["logged"] == true) {
        require_once('pigeonet/api/db.php');

        $id = "";

        if (isset($_COOKIE["id"])) {
            $id = $_COOKIE["id"];
        }


        $stmt = $conn->prepare("SELECT * FROM accounts WHERE login_token = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $row = $result->fetch_array(MYSQLI_ASSOC);
            session_start();
            $_SESSION['logged'] = true;
            $_SESSION['id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['surname'] = $row["surname"];
            $_SESSION['ispremium'] = $row["ispremium"];
            header("location: /board");

        }
    }

    $stmt->close();
}


?>
<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Pigeonet</title>
    <link rel="shortcut icon" href="pigeonet/image/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="pigeonet/style/index.css">
</head>

<body>
    <section class="sticky">
        <div class="bubbles">
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
            <div class="bubble"></div>
        </div>
    </section>
    <div class="image-container">
        <h2>pigeonet</h2>
    </div>
    <div class="slogan">
        <span>Un nuovo modo per connettere le persone</span>
    </div>
    <br><br><br>

    <div class="post-container">
        <div class="post">
            <div class="topinfo">
                <img src="https://picsum.photos/200" class="pic rounded-circle">
                <span class="username"><a>onofrio</a></span>
                <span class="distance">1h fa</span>
            </div>
            <div id="changeTextContainer" >
                <p id="changeText" class="text">Su Pigeonet puoi scrivere tutto ciò che vuoi</p>
            </div>
            <a class="color"><span class="comment-container"><img class="comment-icon" src="pigeonet/image/comment.svg"
                        alt="comment">59</a></span>
            <br>
        </div>
        <div class="post">
            <div class="topinfo">
                <img src="https://picsum.photos/100" class="pic rounded-circle">
                <span class="username"><a>pino</a></span>
                <span class="distance">3h fa</span>
            </div>
            <div id="changeTextContainer2" >
                <p id="changeText2" class="text">Rimani in contatto con i tuoi amici</p>
            </div>
            <a class="color"><span class="comment-container"><img class="comment-icon" src="pigeonet/image/comment.svg"
                        alt="comment">34</a></span>
            <br>
        </div>
    </div>


    <div class="float">
        <h2 class="continue"><a href="/login">Entra</a></h2>
    </div>
</body>

</html>