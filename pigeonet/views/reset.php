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
    <title>Pigeonet - Reset Password</title>
    <link rel="shortcut icon" href="pigeonet/image/favicon.png" type="image/x-icon">
    <link rel="manifest" href="manifest.json">
    <link rel="stylesheet" href="pigeonet/style/login.css">
</head>

<body>
    <div id="preloader"></div>
    <div class="popup">
        <span>Non hai un account?<a class="link" href="/register"> Crealo</a></span>
    </div>
    <div class="container">
        <br>
        <form action="" method="post">
            <?php set_csrf() ?>
            <div class="credentials-container">
                <span class="header">imposta nuova password</span>
                <div class="user-input">
                    <br />
                    <input type="password" name="password" class="inputText" required />
                    <span class="floating-label">Nuova password</span>
                </div>
                <br>
                <button type="submit" class="button" name="recover">Reimposta</button>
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

if (isset($_POST["reset"])) {
    require_once("pigeonet/api/db.php");



    $email = $_GET['email'];

    $stmt = $conn->prepare("SELECT email FROM accounts WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $password_clear = $conn->real_escape_string($_POST["password"]);
    
        $password = password_hash($password_clear, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE accounts SET password = ? WHERE email=?");

        $stmt->bind_param("ss", $password, $email);
        header("location: /login");
        $stmt->execute();
        $stmt->close();
        

        $stmt->close();
        $conn->close();

    }else{
        echo "<h1>Impossibile modificare la passoword</h1>";
    }


}


?>