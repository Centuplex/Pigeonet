<?php
if (isset($_COOKIE["id"])) {
    require_once('pigeonet/api/db.php');
    $id = $_COOKIE["id"];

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
        $stmt->close();
        header("location: /board");

    } else {
        header("location: /logout");
    }
}



?>
<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>Pigeonet - Accedi</title>
    <link rel="shortcut icon" href="pigeonet/image/favicon.png" type="image/x-icon">
    <link rel="manifest" href="manifest.json">
    <link rel="stylesheet" href="pigeonet/style/login.css">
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
    <div id="preloader"></div>
    <div class="popup">
        <span>Non hai un account?<a class="link" href="/register"> Crealo</a></span>
    </div>
    <div class="container">
        <br>
        <form action="" method="post">
            <?php set_csrf() ?>
            <div class="credentials-container">
                <span class="header">accedi</span>
                <div class="user-input">
                    <br />
                    <input type="email" name="email" class="inputText" required />
                    <span class="floating-label">Email</span>
                </div>
                <br>
                <div class="user-input">
                    <br />
                    <input type="password" name="password" class="inputText" required />
                    <span class="floating-label">Password</span>
                </div>
                <br>
                <span class="legal">Proseguendo accetti i <a class="link" href="/terms">Termini e condizioni</a></span>

                <button type="submit" class="button" name="login">Accedi</button>
                <span class="legal"><a class="link" href="/recover">Password dimenticata?</a></span>
            </div>
        </form>
    </div>
    <script src="pigeonet/loader.js"></script>
</body>

</html>
<?php
if (!is_csrf_valid()) {
    exit();
}

if (isset($_POST["login"])) {
    require_once("pigeonet/api/do_login.php");
    do_login($_POST["email"], $_POST["password"]);
}


?>