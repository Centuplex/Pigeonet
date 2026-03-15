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
    <div id="preloader"></div>
    <div class="popup">
        <span>Non hai un account?<a class="link" href="/register"> Crealo</a></span>
    </div>
    <div class="container">
        <br>
        <form action="" method="post">
            <?php set_csrf() ?>
            <div class="credentials-container">
                <span class="header">codice di recupero</span>
                <div class="user-input">
                    <br />
                    <input type="text" name="otp" class="inputText" required />
                    <span class="floating-label">codice a 6 cifre</span>
                </div>
                <br>
                <button type="submit" class="button" name="recover">verifica</button>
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

if (isset($_POST["otp"])) {
    require_once("pigeonet/api/db.php");

    $email = $_GET['email'];

    $otp = $conn->real_escape_string($_POST["otp"]);

    $stmt = $conn->prepare("SELECT otp FROM accounts WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        
        header("location:https://pigeonet.it/reset?email=".$email);

        $stmt->close();
        $conn->close();

    }else{
        echo "<h1>Codice OTP non valido</h1>";
    }



    //$code = generateRandomOTP(6);
    //$stmt = $conn->prepare("UPDATE accounts SET otp = ? WHERE email=?");

    //$stmt->bind_param("ss", $code, $email);
    //$stmt->execute();
    //$stmt->close();
    //$title = "Codice di verifica";

    //$msg = "$code";


    //$headers = [
    //    'From' => 'Palermo <apache@fropity.altervista.org>'
    //];
    //$headers  = 'MIME-Version: 1.0' . "\r\n";
    //$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";

    //mail($email, $title, $msg, $headers);

    //header("location: /otp");

}


?>